<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Message;
use App\Models\Surat;
use App\Models\SuratTemplate;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class SuratController extends Controller
{
    /**
     * Helper untuk mendapatkan Warga pengguna saat ini
     */
    protected function getActiveUserWarga()
    {
        $user = Auth::user();
        if (!$user) return null;

        $warga = null;
        if ($user->warga_id) {
            $warga = Warga::with(['kartuKeluarga.wargas'])->find($user->warga_id);
        }
        if (!$warga && !empty($user->nik)) {
            $warga = Warga::with(['kartuKeluarga.wargas'])->get()->first(function ($w) use ($user) {
                return $w->nik === $user->nik;
            });
            if ($warga) {
                $user->update(['warga_id' => $warga->id]);
            }
        }
        if (!$warga && !empty($user->name)) {
            $warga = Warga::with(['kartuKeluarga.wargas'])->where('name', $user->name)->first();
            if ($warga) {
                $user->update(['warga_id' => $warga->id]);
            }
        }

        return $warga;
    }

    /**
     * Tampilkan daftar pengajuan surat pengantar RT
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        $isModeWarga = $user && ($user->isWarga() || session('active_portal_mode') === 'warga');

        $status = $request->query('status');
        $search = $request->query('search');
        $selectedType = $request->query('type');

        $currentMonth = date('m');
        $currentYear = date('Y');

        // Default: bulan sekarang (current month)
        $selectedMonth = $request->has('month') ? $request->query('month') : $currentMonth;
        $selectedYear = $request->query('year', $currentYear);
        $selectedWargaId = $request->query('warga_id');

        $query = Surat::with(['warga.kartuKeluarga']);

        if ($isModeWarga && $user) {
            $warga = $this->getActiveUserWarga();
            $allowedWargaIds = [-1];
            if ($warga) {
                if ($warga->kartu_keluarga_id && $warga->kartuKeluarga && $warga->kartuKeluarga->wargas->count() > 0) {
                    $allowedWargaIds = $warga->kartuKeluarga->wargas->pluck('id')->toArray();
                } else {
                    $allowedWargaIds = [$warga->id];
                }
            } elseif ($user->warga_id) {
                $allowedWargaIds = [$user->warga_id];
            }

            $query->whereIn('warga_id', $allowedWargaIds);
        }

        // Filter per bulan dan tahun
        if ($selectedMonth !== 'all' && !empty($selectedMonth)) {
            $monthInt = (int)$selectedMonth;
            $yearInt = (int)$selectedYear;
            $query->where(function ($q) use ($monthInt, $yearInt) {
                $q->where(function ($sq) use ($monthInt, $yearInt) {
                    $sq->whereMonth('request_date', $monthInt)
                        ->whereYear('request_date', $yearInt);
                })->orWhere(function ($sq) use ($monthInt, $yearInt) {
                    $sq->whereNull('request_date')
                        ->whereMonth('created_at', $monthInt)
                        ->whereYear('created_at', $yearInt);
                });
            });
        }

        // Filter berdasarkan Warga Pemohon spesifik
        if (!empty($selectedWargaId) && $selectedWargaId !== 'all') {
            $query->where('warga_id', $selectedWargaId);
        }

        // Filter berdasarkan Jenis Surat spesifik
        if (!empty($selectedType) && $selectedType !== 'all') {
            $query->where('type', $selectedType);
        }

        $surats = $query
            ->when($status, function ($query, $status) {
                $query->where('status', $status);
            })
            ->when($search, function ($query, $search) {
                $query->where(function ($q) use ($search) {
                    $q->whereHas('warga', function ($qw) use ($search) {
                        $qw->where('name', 'like', "%{$search}%")
                            ->orWhere('nik', 'like', "%{$search}%");
                    })->orWhere('letter_number', 'like', "%{$search}%")
                        ->orWhere('type', 'like', "%{$search}%")
                        ->orWhere('reason', 'like', "%{$search}%");
                });
            })
            ->latest()
            ->get();

        $totalSurat = $surats->count();
        $totalDisetujui = $surats->whereIn('status', ['Disetujui', 'Selesai'])->count();
        $totalMenunggu = $surats->whereIn('status', ['Menunggu', 'Pending'])->count();

        // Daftar Bulan Bahasa Indonesia
        $monthsList = [
            '01' => 'Januari',
            '02' => 'Februari',
            '03' => 'Maret',
            '04' => 'April',
            '05' => 'Mei',
            '06' => 'Juni',
            '07' => 'Juli',
            '08' => 'Agustus',
            '09' => 'September',
            '10' => 'Oktober',
            '11' => 'November',
            '12' => 'Desember',
        ];

        // Daftar Tahun Tersedia
        $earliestYear = (int) Surat::min('request_date') ? (int) date('Y', strtotime(Surat::min('request_date'))) : (int) date('Y') - 1;
        $latestYear = (int) date('Y') + 1;
        $yearsList = range(max($earliestYear, (int)date('Y') - 3), $latestYear);

        // Daftar Warga yang pernah mengajukan surat
        $availableWargas = Warga::whereIn('id', Surat::distinct('warga_id')->pluck('warga_id'))->orderBy('name')->get();
        $availableTypes = SuratTemplate::orderBy('sort_order')->pluck('name');

        return view('surat.index', compact(
            'surats',
            'totalSurat',
            'totalDisetujui',
            'totalMenunggu',
            'isModeWarga',
            'selectedMonth',
            'selectedYear',
            'selectedWargaId',
            'selectedType',
            'monthsList',
            'yearsList',
            'availableWargas',
            'availableTypes'
        ));
    }

    /**
     * Form pengajuan surat baru
     */
    public function create()
    {
        $user = Auth::user();
        $isModeWarga = $user && ($user->isWarga() || session('active_portal_mode') === 'warga');

        $wargas = collect();
        $selectedWargaId = null;

        if ($isModeWarga && $user) {
            $warga = $this->getActiveUserWarga();

            if ($warga) {
                $selectedWargaId = $warga->id;
                if ($warga->kartu_keluarga_id && $warga->kartuKeluarga && $warga->kartuKeluarga->wargas->count() > 0) {
                    $wargas = $warga->kartuKeluarga->wargas;
                } else {
                    $wargas = collect([$warga]);
                }
            } else {
                // Fallback jika belum tersinkronisasi ke tabel wargas
                $tempWarga = new Warga([
                    'name' => $user->name,
                    'nik' => $user->nik ?? '-',
                    'relation' => 'Kepala Keluarga',
                ]);
                $tempWarga->id = $user->id;
                $wargas = collect([$tempWarga]);
                $selectedWargaId = $tempWarga->id;
            }
        } else {
            // Mode Pengurus / Admin: bisa memilih seluruh warga di RT
            $wargas = Warga::with('kartuKeluarga')->orderBy('name')->get();
        }

        $templates = SuratTemplate::where('is_active', true)
            ->orderBy('sort_order')
            ->orderBy('id')
            ->get();

        return view('surat.create', compact('wargas', 'isModeWarga', 'selectedWargaId', 'templates'));
    }

    /**
     * Bangun nomor surat resmi: [Urut Bulan]/[Kode]_[nort].[norw]/[Bulan Angka]/[Tahun]
     */
    protected function buildLetterNumber(Surat $surat): string
    {
        $bulanSekarang = (int) date('m');
        $tahunSekarang = (int) date('Y');

        $surat->loadMissing('template');
        if ($surat->template && !empty($surat->template->code)) {
            $typeCode = strtoupper(trim($surat->template->code));
        } else {
            $typeLower = strtolower($surat->type ?? '');
        if (str_contains($typeLower, 'domisili')) {
            $typeCode = 'SKD';
        } elseif (str_contains($typeLower, 'kematian') || str_contains($typeLower, 'meninggal')) {
            $typeCode = 'SKK';
        } elseif (str_contains($typeLower, 'tidak mampu') || str_contains($typeLower, 'sktm')) {
            $typeCode = 'SKTM';
        } elseif (str_contains($typeLower, 'pengantar')) {
            $typeCode = 'SKP';
        } elseif (str_contains($typeLower, 'usaha')) {
            $typeCode = 'SKU';
        } else {
            // Singkatan dari huruf awal setiap kata untuk jenis custom
            $acronym = '';
            foreach (preg_split('/\s+/', trim($surat->type ?? '')) as $w) {
                $clean = preg_replace('/[^a-zA-Z0-9]/', '', $w);
                if ($clean !== '') {
                    $acronym .= strtoupper(substr($clean, 0, 1));
                }
            }
            $typeCode = $acronym ?: 'SK';
        }
        }

        $rtRwRaw = $surat->warga?->kartuKeluarga?->rt_rw ?? 'RT 01 / RW 09';
        preg_match('/RT\s*(\d+)/i', $rtRwRaw, $rtMatch);
        preg_match('/RW\s*(\d+)/i', $rtRwRaw, $rwMatch);
        $rtNum = !empty($rtMatch[1]) ? sprintf('%02d', (int) $rtMatch[1]) : '01';
        $rwNum = !empty($rwMatch[1]) ? sprintf('%02d', (int) $rwMatch[1]) : '09';

        // Urutan per jenis surat pada bulan & tahun berjalan (record ini tidak dihitung)
        $approvedCountThisMonth = Surat::whereIn('status', ['Disetujui', 'Selesai'])
            ->where('type', $surat->type)
            ->whereMonth('updated_at', $bulanSekarang)
            ->whereYear('updated_at', $tahunSekarang)
            ->where('id', '!=', $surat->id)
            ->count();

        $romanMonths = [
            1 => 'I', 2 => 'II', 3 => 'III', 4 => 'IV',
            5 => 'V', 6 => 'VI', 7 => 'VII', 8 => 'VIII',
            9 => 'IX', 10 => 'X', 11 => 'XI', 12 => 'XII',
        ];
        $bulanRomawi = $romanMonths[$bulanSekarang] ?? (string) $bulanSekarang;

        return sprintf(
            '%s/%s_%s.%s/%s/%s',
            sprintf('%02d', $approvedCountThisMonth + 1),
            $typeCode,
            $rtNum,
            $rwNum,
            $bulanRomawi,
            $tahunSekarang
        );
    }

    /**
     * Simpan permohonan surat baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'warga_id' => 'required',
            'type' => 'required|string',
            'custom_type' => 'nullable|string',
            'date' => 'required|date',
            'reason' => 'nullable|string',
        ]);

        $type = $request->type;
        if ($type === 'Surat Keterangan Custom') {
            $customVal = trim($request->custom_type ?? '');
            if (!empty($customVal)) {
                if (!str_starts_with(strtolower($customVal), 'surat keterangan')) {
                    $type = 'Surat Keterangan ' . ucwords(strtolower($customVal));
                } else {
                    $type = ucwords(strtolower($customVal));
                }
            } else {
                $type = 'Surat Keterangan Lainnya';
            }
        }

        $suratTemplateId = $request->input('surat_template_id');
        if (!$suratTemplateId && $type) {
            $matchedTpl = SuratTemplate::where('name', $type)->first();
            $suratTemplateId = $matchedTpl?->id;
        }

        $surat = Surat::create([
            'warga_id' => $request->warga_id,
            'type' => $type,
            'surat_template_id' => $suratTemplateId,
            'request_date' => $request->date,
            'reason' => $request->reason ?? '-',
            'status' => 'Menunggu',
        ]);

        // Pengurus/Admin membuat surat langsung terbit (tanpa alur pengajuan & approval)
        $user = Auth::user();
        $isModeWarga = $user && ($user->isWarga() || session('active_portal_mode') === 'warga');

        if (!$isModeWarga) {
            $surat->load('warga.kartuKeluarga');
            $nomorSurat = $this->buildLetterNumber($surat);
            $surat->update([
                'letter_number' => $nomorSurat,
                'status' => 'Disetujui',
            ]);

            return redirect()->route('surat.index')
                ->with('success', "Surat langsung diterbitkan dengan Nomor: {$nomorSurat}");
        }

        try {
            $pemohon = Warga::find($request->warga_id);
            $pemohonName = $pemohon?->name ?? (Auth::user()?->name ?? 'Warga');

            AppNotification::create([
                'target_role' => 'Pengurus',
                'type' => 'surat',
                'title' => 'Pengajuan Surat Baru',
                'message' => "{$pemohonName} mengajukan {$type}. Keperluan: {$request->reason}",
                'icon' => 'fa-file-signature',
                'action_url' => route('surat.index'),
                'is_read' => false,
            ]);

            if (Auth::id()) {
                Message::create([
                    'sender_id' => Auth::id(),
                    'recipient_role' => 'Semua Pengurus',
                    'category' => 'Administrasi',
                    'subject' => "Pengajuan Surat: {$type}",
                    'body' => "Permohonan {$type} atas nama {$pemohonName}.\nKeperluan: {$request->reason}",
                    'message_type' => 'text',
                    'meta_data' => ['surat_id' => $surat->id],
                    'is_read' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Abaikan jika tabel notifikasi/pesan bermasalah
        }

        return redirect()->route('surat.index')->with('success', 'Permohonan surat pengantar berhasil diajukan.');
    }

    /**
     * Setujui & terbitkan nomor surat oleh pengurus
     */
    public function approve(Request $request, $id)
    {
        $surat = Surat::with('warga.kartuKeluarga')->findOrFail($id);

        $nomorSurat = $this->buildLetterNumber($surat);

        $surat->update([
            'letter_number' => $nomorSurat,
            'status' => 'Disetujui',
        ]);

        // Kirim notifikasi ke warga jika memiliki akun
        try {
            $wargaUser = User::where('warga_id', $surat->warga_id)->first();
            if ($wargaUser) {
                AppNotification::create([
                    'user_id' => $wargaUser->id,
                    'title' => 'Surat Pengantar Disetujui',
                    'message' => "Surat Pengantar {$surat->type} Anda telah disetujui Pengurus RT dengan Nomor: {$nomorSurat}.",
                    'type' => 'surat',
                    'action_url' => route('surat.index'),
                    'is_read' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Ignore notification failure
        }

        return redirect()->route('surat.index')->with('success', "Surat Pengantar berhasil disetujui dengan Nomor: {$nomorSurat}");
    }

    /**
     * Tolak permohonan surat
     */
    public function reject(Request $request, $id)
    {
        $surat = Surat::with('warga')->findOrFail($id);

        $request->validate([
            'rejection_reason' => 'nullable|string',
        ]);

        $alasan = $request->rejection_reason ?? 'Persyaratan belum lengkap';

        $surat->update([
            'status' => 'Ditolak',
            'rejection_reason' => $alasan,
        ]);

        // Kirim notifikasi ke warga jika memiliki akun
        try {
            $wargaUser = User::where('warga_id', $surat->warga_id)->first();
            if ($wargaUser) {
                AppNotification::create([
                    'user_id' => $wargaUser->id,
                    'title' => 'Permohonan Surat Ditolak',
                    'message' => "Permohonan {$surat->type} ditolak oleh Pengurus RT. Alasan: {$alasan}.",
                    'type' => 'surat',
                    'action_url' => route('surat.index'),
                    'is_read' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Ignore notification failure
        }

        return redirect()->route('surat.index')->with('success', 'Permohonan surat telah ditolak.');
    }

    /**
     * Batalkan permohonan surat oleh warga pemohon (hanya jika belum diproses / masih Menunggu)
     */
    public function cancel($id)
    {
        $surat = Surat::with('warga')->findOrFail($id);

        $user = Auth::user();
        $isModeWarga = $user && ($user->isWarga() || session('active_portal_mode') === 'warga');

        // Jika mode warga, validasi kepemilikan surat
        if ($isModeWarga && $user) {
            $warga = $this->getActiveUserWarga();
            $allowedWargaIds = [-1];
            if ($warga) {
                if ($warga->kartu_keluarga_id && $warga->kartuKeluarga && $warga->kartuKeluarga->wargas->count() > 0) {
                    $allowedWargaIds = $warga->kartuKeluarga->wargas->pluck('id')->toArray();
                } else {
                    $allowedWargaIds = [$warga->id];
                }
            } elseif ($user->warga_id) {
                $allowedWargaIds = [$user->warga_id];
            }

            if (!in_array($surat->warga_id, $allowedWargaIds)) {
                abort(403, 'Anda tidak memiliki hak akses untuk membatalkan permohonan surat ini.');
            }
        }

        // Hanya permohonan yang masih berstatus Menunggu / Pending yang boleh dibatalkan
        if (!in_array($surat->status, ['Menunggu', 'Pending'])) {
            return redirect()->route('surat.index')->with('error', 'Surat yang sudah disetujui / diproses tidak dapat dibatalkan.');
        }

        $suratType = $surat->type;
        $surat->delete();

        return redirect()->route('surat.index')->with('success', "Permohonan {$suratType} berhasil dibatalkan.");
    }

    /**
     * Cetak dokumen surat pengantar resmi
     */
    public function print($id)
    {
        $surat = Surat::with(['warga.kartuKeluarga'])->findOrFail($id);

        $user = Auth::user();
        $isModeWarga = $user && ($user->isWarga() || session('active_portal_mode') === 'warga');

        if ($isModeWarga && $user) {
            $warga = $this->getActiveUserWarga();
            $allowedWargaIds = [-1];
            if ($warga) {
                if ($warga->kartu_keluarga_id && $warga->kartuKeluarga && $warga->kartuKeluarga->wargas->count() > 0) {
                    $allowedWargaIds = $warga->kartuKeluarga->wargas->pluck('id')->toArray();
                } else {
                    $allowedWargaIds = [$warga->id];
                }
            } elseif ($user->warga_id) {
                $allowedWargaIds = [$user->warga_id];
            }

            if (!in_array($surat->warga_id, $allowedWargaIds)) {
                abort(403, 'Anda tidak memiliki hak akses untuk melihat atau mencetak dokumen ini.');
            }
        }

        return view('surat.print', compact('surat'));
    }

    /**
     * Form edit isi surat resmi oleh pengurus sebelum/sesudah diterbitkan
     */
    public function edit($id)
    {
        $user = Auth::user();
        $isModeWarga = $user && ($user->isWarga() || session('active_portal_mode') === 'warga');
        if ($isModeWarga) {
            abort(403, 'Hanya pengurus yang dapat mengedit dokumen surat resmi.');
        }

        $surat = Surat::with(['warga.kartuKeluarga', 'template'])->findOrFail($id);
        $availableFields = SuratTemplate::availableFields();

        return view('surat.edit', compact('surat', 'availableFields'));
    }

    /**
     * Simpan perubahan isi surat resmi oleh pengurus
     */
    public function update(Request $request, $id)
    {
        $user = Auth::user();
        $isModeWarga = $user && ($user->isWarga() || session('active_portal_mode') === 'warga');
        if ($isModeWarga) {
            abort(403, 'Hanya pengurus yang dapat mengedit dokumen surat resmi.');
        }

        $surat = Surat::with(['warga.kartuKeluarga', 'template'])->findOrFail($id);

        $validated = $request->validate([
            'letter_number' => 'nullable|string|max:100',
            'reason' => 'required|string',
            'title' => 'required|string|max:191',
            'kop_header' => 'nullable|string',
            'opening_text' => 'nullable|string',
            'body_text' => 'nullable|string',
            'closing_text' => 'nullable|string',
            'visible_fields' => 'nullable|array',
            'rt_name' => 'nullable|string|max:120',
            'rw_name' => 'nullable|string|max:120',
            'city_name' => 'nullable|string|max:100',
            'letter_date' => 'nullable|date',
        ]);

        $customData = [
            'title' => strtoupper(trim($validated['title'])),
            'kop_header' => $validated['kop_header'] ?? null,
            'opening_text' => $validated['opening_text'] ?? null,
            'body_text' => $validated['body_text'] ?? null,
            'closing_text' => $validated['closing_text'] ?? null,
            'visible_fields' => $request->input('visible_fields', []),
            'show_pemohon_ttd' => $request->boolean('show_pemohon_ttd'),
            'show_rt_ttd' => $request->boolean('show_rt_ttd'),
            'show_rw_ttd' => $request->boolean('show_rw_ttd'),
            'rt_name' => $validated['rt_name'] ?? null,
            'rw_name' => $validated['rw_name'] ?? null,
            'city_name' => $validated['city_name'] ?? 'Bekasi',
            'letter_date' => $validated['letter_date'] ?? null,
        ];

        $updatePayload = [
            'reason' => $validated['reason'],
            'custom_data' => $customData,
        ];

        if (!empty($validated['letter_number'])) {
            $updatePayload['letter_number'] = trim($validated['letter_number']);
        }

        if ($request->boolean('approve_now') && $surat->status !== 'Disetujui') {
            $updatePayload['status'] = 'Disetujui';
            if (empty($updatePayload['letter_number']) && empty($surat->letter_number)) {
                $updatePayload['letter_number'] = $this->buildLetterNumber($surat);
            }
        }

        $surat->update($updatePayload);

        if ($request->input('action') === 'print') {
            return redirect()->route('surat.print', $surat->id)
                ->with('success', 'Surat berhasil diperbarui dan siap dicetak.');
        }

        return redirect()->route('surat.index')
            ->with('success', 'Isi surat resmi berhasil diperbarui.');
    }
}
