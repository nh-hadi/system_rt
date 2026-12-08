<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\Iuran;
use App\Models\KartuKeluarga;
use App\Models\PembayaranIuran;
use App\Models\RiwayatKas;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class IuranController extends Controller
{
    /**
     * Tampilkan kelola program iuran & dana warga
     */
    public function index(Request $request)
    {
        if (Auth::check() && Auth::user()->isWarga()) {
            return redirect()->route('portal-warga.tagihan');
        }

        $search = $request->query('search');
        $selectedMonth = $request->query('month', (string) date('n'));
        $selectedYear = (int) $request->query('year', date('Y'));

        $iurans = Iuran::withCount('pembayaranIurans')
            ->when($search, function ($query, $search) {
                $query->where('title', 'like', "%{$search}%");
            })
            ->latest()
            ->get();

        $lunasQuery = PembayaranIuran::where('status', 'Lunas');
        if ($selectedMonth !== 'all') {
            $m = max(1, min(12, (int) $selectedMonth));
            $selectedMonth = (string) $m;
            $monthPairs = [
                1 => ['Januari', 'January'],
                2 => ['Februari', 'February'],
                3 => ['Maret', 'March'],
                4 => ['April', 'April'],
                5 => ['Mei', 'May'],
                6 => ['Juni', 'June'],
                7 => ['Juli', 'July'],
                8 => ['Agustus', 'August'],
                9 => ['September', 'September'],
                10 => ['Oktober', 'October'],
                11 => ['November', 'November'],
                12 => ['Desember', 'December'],
            ];
            [$idMonth, $enMonth] = $monthPairs[$m];
            $lunasQuery->where(function ($q) use ($idMonth, $enMonth, $selectedYear, $m) {
                $q->where(function ($pm) use ($idMonth, $enMonth, $selectedYear) {
                    $pm->where('period_month', 'like', "%{$idMonth}%{$selectedYear}%")
                       ->orWhere('period_month', 'like', "%{$enMonth}%{$selectedYear}%");
                })->orWhere(function ($dt) use ($m, $selectedYear) {
                    $dt->where(function ($empty) {
                        $empty->whereNull('period_month')->orWhere('period_month', '');
                    })->whereRaw('MONTH(COALESCE(payment_date, created_at)) = ? AND YEAR(COALESCE(payment_date, created_at)) = ?', [$m, $selectedYear]);
                });
            });
        } else {
            $lunasQuery->where(function ($q) use ($selectedYear) {
                $q->where('period_month', 'like', "%{$selectedYear}%")
                  ->orWhere(function ($dt) use ($selectedYear) {
                      $dt->where(function ($empty) {
                          $empty->whereNull('period_month')->orWhere('period_month', '');
                      })->whereRaw('YEAR(COALESCE(payment_date, created_at)) = ?', [$selectedYear]);
                  });
            });
        }

        $totalTerkumpul = (clone $lunasQuery)->sum('amount_paid');
        $totalKk = KartuKeluarga::count();
        $totalLunasKk = (clone $lunasQuery)->distinct('kartu_keluarga_id')->count('kartu_keluarga_id');
        $totalBelumLunas = max(0, $totalKk - $totalLunasKk);

        return view('iuran.index', compact('iurans', 'totalTerkumpul', 'totalKk', 'totalLunasKk', 'totalBelumLunas', 'selectedMonth', 'selectedYear'));
    }

    /**
     * Form buat program iuran baru
     */
    public function create()
    {
        $kartuKeluargas = KartuKeluarga::with('kepalaKeluarga')->get();
        return view('iuran.create', compact('kartuKeluargas'));
    }

    /**
     * Simpan program iuran baru
     */
    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'type' => 'required|in:Bulanan,Mingguan,Harian,Insidental',
            'amount' => 'required|numeric|min:0',
            'description' => 'nullable|string',
        ]);

        Iuran::create([
            'title' => $request->title,
            'type' => $request->type,
            'amount' => $request->amount,
            'description' => $request->description,
            'status' => 'Aktif',
        ]);

        return redirect()->route('iuran.index')->with('success', 'Program iuran baru berhasil dipublikasikan.');
    }

    /**
     * Detail program iuran & riwayat pembayaran KK
     */
    public function show(Request $request, $id)
    {
        $iuran = Iuran::with(['pembayaranIurans.kartuKeluarga.kepalaKeluarga'])->findOrFail($id);
        $kartuKeluargas = KartuKeluarga::with('kepalaKeluarga')->get();
        $totalKk = $kartuKeluargas->count();

        $selectedMonth = $request->query('month', 'all');
        if ($selectedMonth !== 'all') {
            $selectedMonth = (string) max(1, min(12, (int) $selectedMonth));
        }
        $selectedYear = (int) $request->query('year', date('Y'));

        $applyPeriodFilter = function ($query) use ($selectedMonth, $selectedYear) {
            if ($selectedMonth !== 'all') {
                $m = (int) $selectedMonth;
                $monthPairs = [
                    1 => ['Januari', 'January'], 2 => ['Februari', 'February'], 3 => ['Maret', 'March'],
                    4 => ['April', 'April'], 5 => ['Mei', 'May'], 6 => ['Juni', 'June'],
                    7 => ['Juli', 'July'], 8 => ['Agustus', 'August'], 9 => ['September', 'September'],
                    10 => ['Oktober', 'October'], 11 => ['November', 'November'], 12 => ['Desember', 'December'],
                ];
                [$idMonth, $enMonth] = $monthPairs[$m];
                $query->where(function ($q) use ($idMonth, $enMonth, $selectedYear, $m) {
                    $q->where(function ($pm) use ($idMonth, $enMonth, $selectedYear) {
                        $pm->where('period_month', 'like', "%{$idMonth}%{$selectedYear}%")
                           ->orWhere('period_month', 'like', "%{$enMonth}%{$selectedYear}%");
                    })->orWhere(function ($dt) use ($m, $selectedYear) {
                        $dt->where(function ($empty) {
                            $empty->whereNull('period_month')->orWhere('period_month', '');
                        })->whereRaw('MONTH(COALESCE(payment_date, created_at)) = ? AND YEAR(COALESCE(payment_date, created_at)) = ?', [$m, $selectedYear]);
                    });
                });
            } else {
                $query->where(function ($q) use ($selectedYear) {
                    $q->where('period_month', 'like', "%{$selectedYear}%")
                      ->orWhere(function ($dt) use ($selectedYear) {
                          $dt->where(function ($empty) {
                              $empty->whereNull('period_month')->orWhere('period_month', '');
                          })->whereRaw('YEAR(COALESCE(payment_date, created_at)) = ?', [$selectedYear]);
                      });
                });
            }
        };

        $lunasQuery = PembayaranIuran::where('iuran_id', $id)->where('status', 'Lunas');
        $applyPeriodFilter($lunasQuery);

        $pendingQuery = PembayaranIuran::where('iuran_id', $id)->where('status', 'Pending');
        $applyPeriodFilter($pendingQuery);

        $totalTerkumpul = (float) (clone $lunasQuery)->sum('amount_paid');
        $lunasKkIds = (clone $lunasQuery)->distinct()->pluck('kartu_keluarga_id')->filter()->toArray();
        $pendingKkIds = (clone $pendingQuery)->distinct()->pluck('kartu_keluarga_id')->filter()->diff($lunasKkIds)->toArray();

        $countLunas = count($lunasKkIds);
        $countPending = count($pendingKkIds);
        $countBelum = max(0, $totalKk - $countLunas - $countPending);

        // Ambil pembayaran aktif per KK untuk periode terpilih (abaikan Ditolak, prioritaskan Pending lalu Lunas)
        $pembayaransQuery = PembayaranIuran::where('iuran_id', $id)->where('status', '!=', 'Ditolak');
        $applyPeriodFilter($pembayaransQuery);
        $pembayarans = $pembayaransQuery
            ->orderByRaw("CASE WHEN status = 'Pending' THEN 2 WHEN status = 'Lunas' THEN 1 ELSE 0 END ASC")
            ->get()
            ->keyBy('kartu_keluarga_id');

        return view('iuran.show', compact(
            'iuran',
            'kartuKeluargas',
            'pembayarans',
            'totalKk',
            'countLunas',
            'countPending',
            'countBelum',
            'totalTerkumpul',
            'selectedMonth',
            'selectedYear'
        ));
    }

    /**
     * Simpan transaksi pembayaran iuran (Mendukung Multi-Bulan Sekaligus / Bayar Tunggakan)
     */
    public function storePayment(Request $request, $id)
    {
        $iuran = Iuran::findOrFail($id);

        $request->validate([
            'kartu_keluarga_id' => 'required|exists:kartu_keluargas,id',
            'amount_paid' => 'required|numeric|min:0',
            'payment_date' => 'required|date',
            'payment_method' => 'required|in:Cash,Transfer,QRIS',
            'proof_file' => 'nullable|image|max:2048',
        ]);

        $proofPath = null;
        if ($request->hasFile('proof_file')) {
            $proofPath = $request->file('proof_file')->store('iuran-proofs', 'public');
        }

        $kk = KartuKeluarga::with('kepalaKeluarga')->findOrFail($request->kartu_keluarga_id);

        // Ambil daftar bulan (bisa array period_months[] atau string tunggal period_month atau dipisah koma)
        $periods = [];
        if ($request->has('period_months') && is_array($request->period_months)) {
            $periods = array_filter($request->period_months);
        } elseif ($request->filled('period_month')) {
            $raw = (string)$request->period_month;
            if (str_contains($raw, ',')) {
                $periods = array_map('trim', explode(',', $raw));
            } else {
                $periods = [$raw];
            }
        }

        if (empty($periods)) {
            $periods = [date('F Y')];
        }

        // Hindari duplikasi bulan yang sudah Lunas (mendukung penulisan bulan ID & EN)
        $monthMap = [
            'januari' => 'january', 'februari' => 'february', 'maret' => 'march',
            'april' => 'april', 'mei' => 'may', 'juni' => 'june',
            'juli' => 'july', 'agustus' => 'august', 'september' => 'september',
            'oktober' => 'october', 'november' => 'november', 'desember' => 'december',
        ];
        $existingLunasPeriods = PembayaranIuran::where('iuran_id', $iuran->id)
            ->where('kartu_keluarga_id', $kk->id)
            ->where('status', 'Lunas')
            ->pluck('period_month')
            ->map(function ($pm) use ($monthMap) {
                $norm = strtolower(trim((string) $pm));
                return str_replace(array_keys($monthMap), array_values($monthMap), $norm);
            })
            ->toArray();

        $periods = array_values(array_filter($periods, function ($p) use ($monthMap, $existingLunasPeriods) {
            $norm = str_replace(array_keys($monthMap), array_values($monthMap), strtolower(trim((string) $p)));
            return !in_array($norm, $existingLunasPeriods, true);
        }));

        if (empty($periods)) {
            return redirect()->route('iuran.show', $iuran->id)
                ->with('error', 'Bulan yang dipilih sudah berstatus Lunas untuk KK ini.');
        }

        $totalPeriods = count($periods);
        // Nominal per bulan: jika amount_paid adalah total kumulatif, bagi rata ke tiap bulan
        $nominalPerBulan = $totalPeriods > 0 ? round($request->amount_paid / $totalPeriods, 2) : $iuran->amount;

        DB::transaction(function () use ($iuran, $kk, $request, $proofPath, $periods, $nominalPerBulan, $totalPeriods) {
            $kkName = $kk->kepalaKeluarga?->name ?? 'Warga';
            $pembayaranIds = [];

            foreach ($periods as $month) {
                $pembayaran = PembayaranIuran::create([
                    'iuran_id' => $iuran->id,
                    'kartu_keluarga_id' => $kk->id,
                    'warga_id' => $kk->kepalaKeluarga?->id,
                    'amount_paid' => $nominalPerBulan,
                    'period_month' => $month,
                    'payment_date' => $request->payment_date,
                    'payment_method' => $request->payment_method,
                    'proof_file' => $proofPath,
                    'status' => 'Lunas',
                ]);
                $pembayaranIds[] = $pembayaran->id;
            }

            // Catat ke Riwayat Kas (1 record total mutasi kas dengan keterangan seluruh bulan yang dibayar)
            $firstPaymentId = $pembayaranIds[0] ?? null;
            $monthListStr = implode(', ', $periods);
            RiwayatKas::create([
                'type' => 'Pemasukan',
                'category' => 'Iuran Warga',
                'amount' => $request->amount_paid,
                'transaction_date' => $request->payment_date,
                'description' => "Pembayaran {$iuran->title} ({$monthListStr}) [{$totalPeriods} Bulan] - KK {$kkName}",
                'iuran_payment_id' => $firstPaymentId,
                'proof_file' => $proofPath,
                'created_by' => Auth::id(),
            ]);
        });

        $msg = count($periods) > 1 
            ? "Pembayaran {$totalPeriods} bulan (" . implode(', ', $periods) . ") berhasil dicatat lunas ke kas RT."
            : "Pembayaran iuran berhasil dicatat dan masuk ke kas RT.";

        return redirect()->route('iuran.show', $iuran->id)->with('success', $msg);
    }

    /**
     * Verifikasi pembayaran iuran warga (Pending -> Lunas)
     */
    public function verifyPayment($id)
    {
        $pembayaran = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga'])->findOrFail($id);
        $user = Auth::user();

        DB::transaction(function () use ($pembayaran, $user) {
            $pembayaran->update([
                'status' => 'Lunas',
                'verified_by' => $user?->id,
                'verified_at' => now(),
            ]);

            // Catat ke Riwayat Kas jika belum tercatat
            $existingKas = RiwayatKas::where('iuran_payment_id', $pembayaran->id)->first();
            if (!$existingKas) {
                $kkName = $pembayaran->kartuKeluarga?->kepalaKeluarga?->name ?? 'Warga';
                $iuranTitle = $pembayaran->iuran?->title ?? 'Iuran RT';
                RiwayatKas::create([
                    'type' => 'Pemasukan',
                    'category' => 'Iuran Warga',
                    'amount' => $pembayaran->amount_paid,
                    'transaction_date' => $pembayaran->payment_date ?? now()->toDateString(),
                    'description' => "Pembayaran {$iuranTitle} ({$pembayaran->period_month}) - KK {$kkName}",
                    'iuran_payment_id' => $pembayaran->id,
                    'proof_file' => $pembayaran->proof_file,
                    'created_by' => $user?->id ?? 1,
                ]);
            }
        });

        // Cari akun warga untuk notifikasi dan audit chat
        $wargaUser = null;
        if ($pembayaran->warga_id) {
            $wargaUser = User::where('warga_id', $pembayaran->warga_id)->first();
        }
        if (!$wargaUser && $pembayaran->kartu_keluarga_id) {
            $wargaUser = User::whereHas('warga', function ($q) use ($pembayaran) {
                $q->where('kartu_keluarga_id', $pembayaran->kartu_keluarga_id);
            })->first();
        }

        $iuranTitle = $pembayaran->iuran?->title ?? 'Iuran RT';

        // Buat pesan konfirmasi audit di percakapan jika belum ada
        try {
            $existingMsg = \App\Models\Message::where('pembayaran_iuran_id', $pembayaran->id)
                ->where('message_type', 'iuran_verification')
                ->first();

            if (!$existingMsg) {
                \App\Models\Message::create([
                    'sender_id' => $user?->id ?? 1,
                    'recipient_id' => $wargaUser?->id,
                    'recipient_role' => 'Individu',
                    'category' => 'Iuran',
                    'subject' => "Konfirmasi Lunas: {$iuranTitle}",
                    'body' => "Pembayaran {$iuranTitle} ({$pembayaran->period_month}) sebesar Rp " . number_format($pembayaran->amount_paid, 0, ',', '.') . " telah diverifikasi & disetujui LUNAS oleh Bendahara/Pengurus RT via Manajemen Iuran. Kuitansi digital telah aktif.",
                    'message_type' => 'iuran_verification',
                    'pembayaran_iuran_id' => $pembayaran->id,
                    'meta_data' => [
                        'amount' => $pembayaran->amount_paid,
                        'period' => $pembayaran->period_month,
                        'iuran_title' => $iuranTitle,
                        'status' => 'Lunas',
                        'receipt_no' => 'KWT-RT02-' . str_pad($pembayaran->id, 5, '0', STR_PAD_LEFT),
                        'verified_by_name' => $user?->name ?? 'Pengurus RT',
                        'verified_at' => now()->toDateTimeString(),
                    ],
                    'is_read' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Abaikan kesalahan pencatatan chat
        }

        // Kirim notifikasi sistem ke Warga
        try {
            if ($wargaUser) {
                AppNotification::create([
                    'user_id' => $wargaUser->id,
                    'title' => 'Pembayaran Terverifikasi',
                    'message' => "Pembayaran {$iuranTitle} ({$pembayaran->period_month}) sebesar Rp " . number_format($pembayaran->amount_paid, 0, ',', '.') . " telah diverifikasi oleh Bendahara/Pengurus RT.",
                    'type' => 'iuran',
                    'icon' => 'fas fa-circle-check',
                    'action_url' => route('notifikasi.index'),
                    'is_read' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Abaikan kesalahan notifikasi
        }

        return redirect()->back()->with('success', 'Pembayaran warga berhasil diverifikasi, dicatat ke kas RT, dan disinkronkan ke audit chat.');
    }

    /**
     * Hapus program iuran
     */
    public function destroy($id)
    {
        $iuran = Iuran::findOrFail($id);
        $iuran->pembayaranIurans()->delete();
        $iuran->delete();

        return redirect()->route('iuran.index')->with('success', 'Program iuran berhasil dihapus.');
    }
}
