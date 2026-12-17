<?php

namespace App\Http\Controllers;

use App\Models\Iuran;
use App\Models\PembayaranIuran;
use App\Models\Pengumuman;
use App\Models\Surat;
use App\Models\KartuKeluarga;
use App\Models\Warga;
use App\Models\House;
use App\Models\PaymentMethod;
use App\Models\AppNotification;
use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Str;
use App\Services\IuranAllocationService;
use App\Traits\ImageCompressor;

class PortalWargaController extends Controller
{
    use ImageCompressor;
    /**
     * Helper untuk memastikan relasi Warga & KK pengguna saat ini
     */
    protected function getWargaData()
    {
        $user = Auth::user();
        
        // Super Administrator adalah akun pengelola sistem dan tidak memiliki kewajiban/data iuran pribadi
        if ($user->isAdmin()) {
            if ($user->warga_id) {
                $user->warga_id = null;
                $user->save();
            }
            return [$user, null, null];
        }

        $warga = null;
        if ($user->warga_id) {
            $warga = Warga::with(['kartuKeluarga.wargas', 'kartuKeluarga.kepalaKeluarga'])->find($user->warga_id);
        }

        // Cari berdasarkan data profil pengguna jika belum terhubung
        if (!$warga) {
            if (!empty($user->nik)) {
                $warga = Warga::with(['kartuKeluarga.wargas', 'kartuKeluarga.kepalaKeluarga'])->get()->first(function ($w) use ($user) {
                    return $w->nik === $user->nik;
                });
            }
            if (!$warga && !empty($user->phone)) {
                $warga = Warga::with(['kartuKeluarga.wargas', 'kartuKeluarga.kepalaKeluarga'])->get()->first(function ($w) use ($user) {
                    return $w->phone === $user->phone;
                });
            }
            if (!$warga && !empty($user->name)) {
                $warga = Warga::with(['kartuKeluarga.wargas', 'kartuKeluarga.kepalaKeluarga'])->where('name', $user->name)->first();
            }

            if ($warga) {
                $user->warga_id = $warga->id;
                $user->save();
            }
        }

        $kk = $warga?->kartuKeluarga;

        return [$user, $warga, $kk];
    }

    /**
     * Beranda / Dashboard Khusus Warga
     */
    public function index()
    {
        list($user, $warga, $kk) = $this->getWargaData();

        $activeIurans = $kk ? Iuran::with('iuranYear')->where('status', 'Aktif')->get() : collect();
        $allPaymentsKk = $kk
            ? PembayaranIuran::where('kartu_keluarga_id', $kk->id)->latest()->get()
            : collect();

        $tagihanList = [];
        $totalTagihanNominal = 0;
        $countLunas = $allPaymentsKk->where('status', 'Lunas')->count();
        $countPending = 0;
        $countBelumLunas = 0;
        $rentangTunggakan = null;

        if ($kk) {
            $currentYear = (int) date('Y');
            $currentMonth = (int) date('n');

            foreach ($activeIurans as $iuran) {
                $isMonthly = !in_array($iuran->type, ['Insidental', 'Sekali Bayar'], true);

                if ($isMonthly) {
                    $periods = IuranAllocationService::outstandingPeriodsForKk(
                        $iuran,
                        $kk,
                        $currentYear,
                        $currentMonth
                    );

                    foreach ($periods as $period) {
                        if (($period['status'] ?? '') === 'Pending') {
                            $countPending++;
                        } else {
                            $countBelumLunas++;
                            $totalTagihanNominal += (float) ($period['amount'] ?? 0);
                        }
                        $tagihanList[] = $period;
                    }
                } else {
                    $pem = $allPaymentsKk->where('iuran_id', $iuran->id)
                        ->sortByDesc('created_at')
                        ->pipe(fn($g) => $g->firstWhere('status', 'Lunas') ?? $g->first());
                    $status = $pem ? $pem->status : 'Belum Lunas';

                    if ($status === 'Pending') {
                        $countPending++;
                        $tagihanList[] = [
                            'iuran' => $iuran,
                            'status' => 'Pending',
                            'payment' => $pem,
                            'amount' => (float) $iuran->amount,
                            'period' => $pem?->period_month ?: date('F Y'),
                            'year' => $currentYear,
                            'month' => $currentMonth,
                        ];
                    } elseif ($status !== 'Lunas') {
                        $countBelumLunas++;
                        $totalTagihanNominal += (float) $iuran->amount;
                        $tagihanList[] = [
                            'iuran' => $iuran,
                            'status' => 'Belum Lunas',
                            'payment' => $pem,
                            'amount' => (float) $iuran->amount,
                            'period' => $pem?->period_month ?: date('F Y'),
                            'year' => $currentYear,
                            'month' => $currentMonth,
                        ];
                    }
                }
            }

            usort($tagihanList, fn(array $a, array $b) =>
                [$a['year'] ?? 0, $a['month'] ?? 0] <=> [$b['year'] ?? 0, $b['month'] ?? 0]
            );

            $unpaidOnly = array_values(array_filter($tagihanList, fn($t) => ($t['status'] ?? '') !== 'Pending'));
            if (count($unpaidOnly) > 0) {
                $firstP = $unpaidOnly[0]['period'] ?? '';
                $lastP = $unpaidOnly[count($unpaidOnly) - 1]['period'] ?? '';
                $rentangTunggakan = (count($unpaidOnly) === 1 || $firstP === $lastP)
                    ? $firstP
                    : "{$firstP} s/d {$lastP}";
            }
        }

        // Pengumuman terbaru & disematkan
        $pengumumans = Pengumuman::orderBy('is_pinned', 'desc')->latest()->take(3)->get();

        // Riwayat surat pengantar warga
        $recentSurat = $warga 
            ? Surat::where('warga_id', $warga->id)->latest()->take(3)->get()
            : collect();

        // 3 Pembayaran Terakhir
        $recentPayments = $kk 
            ? PembayaranIuran::with('iuran')->where('kartu_keluarga_id', $kk->id)->where('status', 'Lunas')->latest()->take(3)->get()
            : collect();

        // Ambil data Ketua RT asli dari tabel Pengurus
        $ketuaRt = \App\Models\Pengurus::with('warga.kartuKeluarga')
            ->where('status', 'Aktif')
            ->where(function($q) {
                $q->where('position', 'like', '%ketua rt%')
                  ->orWhere('position', 'like', '%ketua%');
            })
            ->where('position', 'not like', '%wakil%')
            ->first();

        // Cari juga seksi keamanan / satpam jika ada di pengurus
        $kontakKeamanan = \App\Models\Pengurus::with('warga')
            ->where('status', 'Aktif')
            ->where(function($q) {
                $q->where('position', 'like', '%keamanan%')
                  ->orWhere('position', 'like', '%satpam%')
                  ->orWhere('position', 'like', '%ronda%')
                  ->orWhere('position', 'like', '%trantib%');
            })
            ->first();

        return view('portal-warga.index', compact(
            'user',
            'warga',
            'kk',
            'activeIurans',
            'tagihanList',
            'totalTagihanNominal',
            'countLunas',
            'countPending',
            'countBelumLunas',
            'rentangTunggakan',
            'pengumumans',
            'recentSurat',
            'recentPayments',
            'ketuaRt',
            'kontakKeamanan'
        ));
    }

    /**
     * Halaman Cek Tagihan & Riwayat Tagihan Warga
     */
    public function tagihan(Request $request)
    {
        list($user, $warga, $kk) = $this->getWargaData();

        $activeBills = [];
        $allPayments = collect();
        $totalNominalBelumBayar = 0;
        $totalNominalPending = 0;
        $totalNominalLunasTahunIni = 0;

        // Hanya muat data tagihan jika user memiliki data KK warga yang sah
        if ($kk) {
            $activeIurans = Iuran::with('iuranYear')->where('status', 'Aktif')->get();
            
            // Seluruh riwayat pembayaran KK
            $allPayments = PembayaranIuran::with('iuran')
                ->where('kartu_keluarga_id', $kk->id)
                ->orderBy('created_at', 'desc')
                ->get();

            $currentYear = (int) date('Y');
            $currentMonth = (int) date('n');

            foreach ($activeIurans as $iuran) {
                $isMonthly = !in_array($iuran->type, ['Insidental', 'Sekali Bayar'], true);

                if ($isMonthly) {
                    $periods = IuranAllocationService::outstandingPeriodsForKk(
                        $iuran,
                        $kk,
                        $currentYear,
                        $currentMonth
                    );

                    foreach ($periods as $period) {
                        if ($period['status'] === 'Pending') {
                            $totalNominalPending += $period['amount'];
                        } else {
                            $totalNominalBelumBayar += $period['amount'];
                        }

                        $activeBills[] = $period;
                    }
                } else {
                    $pem = $allPayments->where('iuran_id', $iuran->id)
                        ->sortByDesc('created_at')
                        ->pipe(fn($g) => $g->firstWhere('status', 'Lunas') ?? $g->first());
                    $status = $pem ? $pem->status : 'Belum Lunas';

                    if ($status === 'Belum Lunas' || $status === 'Ditolak') {
                        $totalNominalBelumBayar += $iuran->amount;
                    } elseif ($status === 'Pending') {
                        $totalNominalPending += $iuran->amount;
                    }

                    $activeBills[] = [
                        'iuran' => $iuran,
                        'status' => $status,
                        'payment' => $pem,
                        'amount' => (float) $iuran->amount,
                        'period' => $pem?->period_month ?: date('F Y'),
                    ];
                }
            }

            // Total nominal terbayar (Lunas + Cicilan) tahun ini
            $currentYear = date('Y');
            foreach ($allPayments as $p) {
                if (in_array($p->status, ['Lunas', 'Cicilan'], true) && (!empty($p->payment_date) && date('Y', strtotime($p->payment_date)) == $currentYear)) {
                    $totalNominalLunasTahunIni += $p->amount_paid;
                }
            }

            // Urutkan tunggakan dari periode paling lama agar warga melunasi yang tertua lebih dulu
            usort($activeBills, fn(array $a, array $b) =>
                [$a['year'] ?? 0, $a['month'] ?? 0] <=> [$b['year'] ?? 0, $b['month'] ?? 0]
            );
        }

        // Pastikan tabel payment_methods tersedia & ambil metode pembayaran aktif
        $this->ensurePaymentMethodsTableExists();
        $paymentMethods = PaymentMethod::active()->orderBy('order_num')->get();

        // Bank Accounts resmi RT dari database
        $bankAccounts = $paymentMethods->where('category', 'Bank')->map(function ($pm) {
            $code = strtoupper($pm->code ?: 'BANK');
            $color = match ($code) {
                'BCA' => 'blue',
                'MANDIRI' => 'amber',
                'BRI' => 'indigo',
                'BNI' => 'emerald',
                default => 'purple',
            };
            return [
                'id' => $pm->id,
                'bank' => $pm->name,
                'acc_number' => $pm->account_number,
                'acc_name' => $pm->account_name,
                'badge' => $code,
                'color' => $color,
                'instructions' => $pm->instructions,
            ];
        })->values();

        $qrisMethods = $paymentMethods->where('category', 'QRIS')->values();
        $ewalletMethods = $paymentMethods->where('category', 'E-Wallet')->values();
        $cashMethods = $paymentMethods->where('category', 'Tunai')->values();

        return view('portal-warga.tagihan', compact(
            'user',
            'warga',
            'kk',
            'activeBills',
            'allPayments',
            'totalNominalBelumBayar',
            'totalNominalPending',
            'totalNominalLunasTahunIni',
            'bankAccounts',
            'paymentMethods',
            'qrisMethods',
            'ewalletMethods',
            'cashMethods'
        ));
    }

    /**
     * Pastikan tabel payment_methods sudah ada (auto-provisioning)
     */
    protected function ensurePaymentMethodsTableExists(): void
    {
        try {
            if (!Schema::hasTable('payment_methods')) {
                Schema::create('payment_methods', function (Blueprint $table) {
                    $table->id();
                    $table->string('category', 50)->default('Bank');
                    $table->string('name', 100);
                    $table->string('code', 30)->nullable();
                    $table->string('account_number', 100)->nullable();
                    $table->string('account_name', 150)->nullable();
                    $table->string('qr_image', 255)->nullable();
                    $table->text('instructions')->nullable();
                    $table->boolean('is_active')->default(true);
                    $table->integer('order_num')->default(0);
                    $table->timestamps();
                });
            }

            if (PaymentMethod::count() === 0) {
                PaymentMethod::create([
                    'category' => 'Bank',
                    'name' => 'Bank Central Asia (BCA)',
                    'code' => 'BCA',
                    'account_number' => '8210-9988-771',
                    'account_name' => 'KAS RT 02 RW 09 DIGITAL',
                    'instructions' => 'Sertakan keterangan transfer: Iuran_[Nama/NoRumah]',
                    'is_active' => true,
                    'order_num' => 1,
                ]);
                PaymentMethod::create([
                    'category' => 'Bank',
                    'name' => 'Bank Mandiri',
                    'code' => 'MANDIRI',
                    'account_number' => '1300-0987-6543-2',
                    'account_name' => 'KAS RUKUN TETANGGA 02',
                    'instructions' => 'Sertakan keterangan transfer: Iuran_[Nama/NoRumah]',
                    'is_active' => true,
                    'order_num' => 2,
                ]);
                PaymentMethod::create([
                    'category' => 'Bank',
                    'name' => 'Bank BRI',
                    'code' => 'BRI',
                    'account_number' => '0123-01-098765-50-8',
                    'account_name' => 'BENDAHARA RT 02 DIGITAL',
                    'instructions' => 'Sertakan keterangan transfer: Iuran_[Nama/NoRumah]',
                    'is_active' => true,
                    'order_num' => 3,
                ]);
                PaymentMethod::create([
                    'category' => 'QRIS',
                    'name' => 'QRIS RT 02 Digital',
                    'code' => 'QRIS',
                    'account_number' => 'NMID: ID102003004009',
                    'account_name' => 'KAS RT 02 RW 09',
                    'instructions' => 'Dapat dipindai menggunakan seluruh aplikasi Mobile Banking dan e-Wallet (GoPay, OVO, DANA, LinkAja, ShopeePay).',
                    'is_active' => true,
                    'order_num' => 4,
                ]);
                PaymentMethod::create([
                    'category' => 'Tunai',
                    'name' => 'Pembayaran Tunai (Cash)',
                    'code' => 'CASH',
                    'account_number' => 'Sekretariat / Pos Ronda',
                    'account_name' => 'Bendahara RT 02',
                    'instructions' => 'Serahkan dana tunai langsung ke Bendahara RT 02 lalu konfirmasi lewat sistem agar dicatat.',
                    'is_active' => true,
                    'order_num' => 5,
                ]);
            }
        } catch (\Throwable $e) {
            // Ignore error
        }
    }

    /**
     * Konfirmasi Pembayaran Mandiri oleh Warga
     */
    public function storePayment(Request $request)
    {
        list($user, $warga, $kk) = $this->getWargaData();

        if (!$kk) {
            return back()->with('error', 'Data Kartu Keluarga Anda belum terdaftar dalam sistem RT.');
        }

        $request->validate([
            'iuran_id' => 'required|exists:iurans,id',
            'amount_paid' => 'required|numeric|min:1000',
            'period_month' => 'required|string|max:50',
            'payment_date' => 'required|date',
            'payment_method' => 'required|string|max:50',
            'proof_file' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
            'note' => 'nullable|string|max:255',
            'channel_name' => 'nullable|string|max:100',
        ], [
            'proof_file.required' => 'Bukti pembayaran / struk transfer wajib diunggah.',
            'proof_file.image' => 'File bukti pembayaran harus berupa gambar (JPG, PNG, atau WEBP).',
            'proof_file.max' => 'Ukuran file bukti pembayaran maksimal 10MB sebelum dikompresi.',
        ]);

        $iuran = Iuran::findOrFail($request->iuran_id);

        $proofPath = null;
        if ($request->hasFile('proof_file')) {
            $proofPath = $this->compressAndStoreProof($request->file('proof_file'));
        }

        // Petakan metode pembayaran ke enum valid ['Cash', 'Transfer', 'QRIS']
        $rawMethod = strtolower($request->payment_method);
        if (in_array($rawMethod, ['cash', 'tunai'])) {
            $enumMethod = 'Cash';
        } elseif ($rawMethod === 'qris') {
            $enumMethod = 'QRIS';
        } else {
            $enumMethod = 'Transfer';
        }

        $note = $request->note;
        if ($request->filled('channel_name')) {
            $note = ($note ? $note . ' ' : '') . '[' . $request->channel_name . ']';
        }

        $pembayaran = PembayaranIuran::create([
            'iuran_id' => $iuran->id,
            'kartu_keluarga_id' => $kk->id,
            'warga_id' => $warga?->id ?? $kk->kepalaKeluarga?->id,
            'amount_paid' => $request->amount_paid,
            'period_month' => $request->period_month,
            'payment_date' => $request->payment_date,
            'payment_method' => $enumMethod,
            'proof_file' => $proofPath,
            'note' => $note,
            'status' => 'Pending', // Menunggu verifikasi oleh Bendahara/Pengurus RT
        ]);

        // Buat Chat Masuk Bukti Iuran ke Obrolan Pengurus (Audit Chat Thread)
        try {
            $payerName = $warga?->name ?? ($kk->kepalaKeluarga?->name ?? 'Warga');
            Message::create([
                'sender_id' => $user->id,
                'recipient_role' => 'Semua Pengurus',
                'category' => 'Iuran',
                'subject' => "Setoran Iuran {$iuran->title} ({$request->period_month})",
                'body' => $note ?: "Saya telah mengirimkan konfirmasi pembayaran {$iuran->title} ({$request->period_month}) sebesar Rp " . number_format($request->amount_paid, 0, ',', '.') . " via {$enumMethod}.",
                'attachment' => $proofPath,
                'message_type' => 'iuran_submission',
                'pembayaran_iuran_id' => $pembayaran->id,
                'meta_data' => [
                    'amount' => $request->amount_paid,
                    'period' => $request->period_month,
                    'method' => $enumMethod,
                    'iuran_title' => $iuran->title,
                    'status' => 'Pending',
                    'warga_name' => $payerName,
                    'house_number' => $kk->house_number,
                    'note' => $note,
                ],
                'is_read' => false,
            ]);
        } catch (\Throwable $e) {
            // Ignore chat creation failure
        }

        // Buat Notifikasi ke Pengurus RT
        try {
            $channelLabel = $request->filled('channel_name') ? " ({$request->channel_name})" : "";
            AppNotification::create([
                'title' => 'Konfirmasi Pembayaran Iuran Warga',
                'message' => "Warga {$warga?->name} (KK: {$kk->house_number}) telah mengunggah bukti bayar {$iuran->title} ({$request->period_month}) sebesar Rp " . number_format($request->amount_paid, 0, ',', '.') . " via {$enumMethod}{$channelLabel}.",
                'type' => 'iuran',
                'target_role' => 'Pengurus',
                'action_url' => route('notifikasi.index', ['user_id' => $user->id]),
                'is_read' => false,
            ]);
        } catch (\Throwable $e) {
            // Ignore notification failure
        }

        if ($request->input('redirect_to') === 'notifikasi') {
            return redirect()->route('notifikasi.index')
                ->with('success', 'Konfirmasi setoran iuran berhasil dikirim! Kartu pembayaran telah masuk ke ruang percakapan dan menunggu verifikasi Bendahara RT.');
        }

        return redirect()->route('portal-warga.tagihan')
            ->with('success', 'Konfirmasi pembayaran berhasil dikirim! Status saat ini Menunggu Verifikasi Bendahara RT. Anda juga dapat memantau percakapan di menu Notifikasi & Chat.');
    }

    /**
     * Halaman Pengumuman & Agenda RT Khusus Warga
     */
    public function pengumuman(Request $request)
    {
        $search = $request->query('search');
        $category = $request->query('category');

        $query = Pengumuman::with('author')
            ->when($search, function ($q, $search) {
                $q->where(function ($sub) use ($search) {
                    $sub->where('title', 'like', "%{$search}%")
                        ->orWhere('content', 'like', "%{$search}%")
                        ->orWhere('location', 'like', "%{$search}%");
                });
            })
            ->when($category && $category !== 'all', function ($q) use ($category) {
                $q->where('category', $category);
            });

        $pengumumans = $query->orderBy('is_pinned', 'desc')
            ->latest()
            ->paginate(9)
            ->withQueryString();

        $totalAll = Pengumuman::count();
        $totalKerjaBakti = Pengumuman::where('category', 'Kerja Bakti')->count();
        $totalRapat = Pengumuman::where('category', 'Rapat')->count();
        $totalPenting = Pengumuman::where('category', 'Penting')->count();
        $totalInformasi = Pengumuman::where('category', 'Informasi')->count();

        return view('portal-warga.pengumuman', compact(
            'pengumumans',
            'search',
            'category',
            'totalAll',
            'totalKerjaBakti',
            'totalRapat',
            'totalPenting',
            'totalInformasi'
        ));
    }

    /**
     * Halaman Profil Warga Lengkap (Data Pribadi, KK, KTW Digital, Kontak, Password)
     */
    public function profil()
    {
        list($user, $warga, $kk) = $this->getWargaData();

        $familyMembers = $kk ? $kk->wargas()->get() : ($warga ? collect([$warga]) : collect());

        // Statistik Warga
        $stats = [
            'total_surat' => $warga ? Surat::where('warga_id', $warga->id)->count() : 0,
            'surat_selesai' => $warga ? Surat::where('warga_id', $warga->id)->where('status', 'Approved')->count() : 0,
            'total_iuran_lunas' => $kk ? PembayaranIuran::where('kartu_keluarga_id', $kk->id)->where('status', 'Lunas')->sum('amount_paid') : 0,
            'total_pesan' => Message::where('sender_id', $user->id)->count(),
        ];

        $masterBloks = \App\Models\MasterBlok::with('masterRt')->orderBy('nama_blok')->get();
        $linkedHouse = $this->resolveLinkedHouse($user, $warga);
        $isPasswordLocked = (bool) ($linkedHouse && $linkedHouse->password_changed);

        return view('portal-warga.profil', compact('user', 'warga', 'kk', 'familyMembers', 'stats', 'masterBloks', 'linkedHouse', 'isPasswordLocked'));
    }

    /**
     * Cari data Master Rumah (House) yang terhubung dengan akun portal warga saat ini.
     */
    protected function resolveLinkedHouse($user, ?Warga $warga = null): ?House
    {
        if (!$user) {
            return null;
        }

        $email = strtolower(trim((string) ($user->email ?? '')));
        if (str_ends_with($email, '@hunian.rt.local')) {
            $prefix = Str::before($email, '@hunian.rt.local');
            $house = House::whereRaw("LOWER(REPLACE(username, '/', '-')) = ?", [$prefix])->first();
            if ($house) {
                return $house;
            }
        }

        $warga = $warga ?? ($user->warga_id ? Warga::find($user->warga_id) : null);
        if ($warga) {
            if (!empty($warga->house_id)) {
                $house = House::find($warga->house_id);
                if ($house) {
                    return $house;
                }
            }

            return House::where('owner_warga_id', $warga->id)
                ->where('is_primary_home', true)
                ->first();
        }

        return null;
    }

    /**
     * Update Informasi Kontak & Profil Warga
     */
    public function updateProfil(Request $request)
    {
        $this->ensureWargaColumnsExist();
        list($user, $warga, $kk) = $this->getWargaData();

        $request->validate([
            'name' => 'required|string|max:150',
            'blok' => 'nullable|string|max:50',
            'nomor_rumah' => 'nullable|string|max:50',
            'house_number' => 'nullable|string|max:50',
            'birthplace' => 'nullable|string|max:100',
            'birthdate' => 'nullable|date',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:150|unique:users,email,' . $user->id,
            'job' => 'nullable|string|max:100',
            'religion' => 'nullable|string|max:50',
            'gender' => 'nullable',
        ]);

        $blokVal = $request->blok ?: ($kk?->blok ?? $user->blok);
        $nomorVal = $request->nomor_rumah ?: ($kk?->nomor_rumah ?? $user->nomor_rumah);
        $combinedHouse = $request->filled('blok') || $request->filled('nomor_rumah')
            ? trim(($blokVal ?? '') . ($nomorVal ? ' No. ' . $nomorVal : ''))
            : $request->house_number;

        // Update User
        $user->name = $request->name;
        if ($request->filled('blok')) {
            $user->blok = $blokVal;
        }
        if ($request->filled('nomor_rumah')) {
            $user->nomor_rumah = $nomorVal;
        }
        if ($combinedHouse) {
            $user->house_number = $combinedHouse;
        }
        if ($request->filled('email')) {
            $user->email = $request->email;
        }
        if ($request->filled('phone')) {
            $user->phone = $request->phone;
        }
        $user->save();

        // Update Kartu Keluarga
        if ($kk) {
            if ($request->filled('blok')) {
                $kk->blok = $blokVal;
            }
            if ($request->filled('nomor_rumah')) {
                $kk->nomor_rumah = $nomorVal;
            }
            if ($combinedHouse) {
                $kk->house_number = $combinedHouse;
            }
            $kk->save();
        }

        // Update Warga
        if ($warga) {
            if ($request->filled('blok')) {
                $warga->blok = $blokVal;
            }
            if ($request->filled('nomor_rumah')) {
                $warga->nomor_rumah = $nomorVal;
            }
            $warga->name = $request->name;
            if ($request->filled('phone')) {
                $warga->phone = $request->phone;
            }
            if ($request->filled('job')) {
                $warga->job = $request->job;
            }
            if ($request->filled('religion')) {
                $warga->religion = $request->religion;
            }
            if ($request->has('birthplace') && Schema::hasColumn('wargas', 'birthplace')) {
                $warga->birthplace = $request->birthplace;
            }
            if ($request->filled('birthdate')) {
                $warga->birthdate = $request->birthdate;
            }
            if ($request->filled('gender')) {
                $warga->gender = (str_starts_with(strtoupper($request->gender), 'P')) ? 'P' : 'L';
            }
            $warga->save();
        }

        return redirect()->route('portal-warga.profil')
            ->with('success', 'Data profil Anda berhasil diperbarui.');
    }

    /**
     * Pastikan tabel wargas memiliki kolom tambahan seperti birthplace
     */
    protected function ensureWargaColumnsExist(): void
    {
        try {
            if (Schema::hasTable('wargas') && !Schema::hasColumn('wargas', 'birthplace')) {
                Schema::table('wargas', function (Blueprint $table) {
                    $table->string('birthplace', 100)->nullable()->after('gender')->comment('Tempat Lahir');
                });
            }
        } catch (\Throwable $e) {
            // ignore
        }
    }

    /**
     * Update Kata Sandi / Password Akun Warga
     */
    public function updatePassword(Request $request)
    {
        $user = Auth::user();
        $linkedHouse = $this->resolveLinkedHouse($user);

        if ($linkedHouse && $linkedHouse->password_changed) {
            $msg = 'Kata sandi akun unit Anda sudah pernah diganti sebelumnya. Untuk keamanan, perubahan kata sandi selanjutnya harus meminta persetujuan / reset langsung oleh Pengurus RT.';
            return back()->with('error', $msg)->withErrors(['current_password' => $msg]);
        }

        $request->validate([
            'current_password' => 'required|string',
            'password' => 'required|string|min:8|confirmed',
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.min' => 'Kata sandi baru minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Kata sandi saat ini yang Anda masukkan salah.']);
        }

        $hashed = Hash::make($request->password);
        $user->password = $hashed;
        $user->save();

        if ($linkedHouse) {
            $linkedHouse->forceFill([
                'password' => $hashed,
                'password_changed' => true,
            ])->save();
        }

        return redirect()->route('portal-warga.profil')
            ->with('success', 'Kata sandi akun Anda berhasil diperbarui! Perubahan selanjutnya hanya dapat dilakukan melalui Pengurus RT.');
    }

    /**
     * Upload / Update Foto Profil Warga
     */
    public function updatePhoto(Request $request)
    {
        list($user, $warga, $kk) = $this->getWargaData();

        $request->validate([
            'photo' => 'required|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'photo.required' => 'Pilih file foto terlebih dahulu.',
            'photo.image' => 'File harus berupa gambar valid.',
            'photo.mimes' => 'Format foto harus JPEG, PNG, JPG, atau WEBP.',
            'photo.max' => 'Ukuran file foto maksimal 10 MB.',
        ]);

        if ($request->hasFile('photo')) {
            // Kompresi gambar otomatis menjadi ringan & tetap HD
            $path = $this->compressAndStoreImage($request->file('photo'), 'warga-photos', 1000, 85);

            if ($warga) {
                if ($warga->photo && Storage::disk('public')->exists($warga->photo)) {
                    Storage::disk('public')->delete($warga->photo);
                }
                $warga->photo = $path;
                $warga->save();
            }
        }

        return redirect()->route('portal-warga.profil')
            ->with('success', 'Foto profil berhasil diperbarui dan dioptimasi.');
    }

    /**
     * Tambah Anggota Keluarga Baru oleh Warga
     */
    public function storeAnggotaKeluarga(Request $request)
    {
        list($user, $warga, $kk) = $this->getWargaData();

        if (!$kk) {
            return back()->with('error', 'Data keluarga Anda belum terdaftar di sistem.');
        }

        $request->validate([
            'relation' => 'required|string|max:50',
            'name' => 'required|string|max:255',
            'nik' => 'required|numeric|digits:16',
            'gender' => 'required',
            'birthplace' => 'nullable|string|max:100',
            'birthdate' => 'nullable|date',
            'religion' => 'nullable|string|max:50',
            'job' => 'nullable|string|max:100',
            'phone' => 'nullable|string|max:30',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:10240',
        ], [
            'name.required' => 'Nama lengkap anggota keluarga wajib diisi.',
            'nik.required' => 'NIK 16 digit wajib diisi.',
            'nik.digits' => 'NIK harus berjumlah tepat 16 digit angka.',
            'relation.required' => 'Hubungan keluarga wajib dipilih.',
            'gender.required' => 'Jenis kelamin wajib dipilih.',
        ]);

        $this->ensureWargaColumnsExist();

        // Map gender to database ENUM ('L', 'P')
        $gender = (str_starts_with(strtoupper($request->gender), 'P')) ? 'P' : 'L';

        // Map relation to database ENUM ('Kepala Keluarga', 'Istri', 'Anak', 'Orang Tua', 'Lainnya')
        $validRelations = ['Kepala Keluarga', 'Istri', 'Anak', 'Orang Tua', 'Lainnya'];
        $relation = in_array($request->relation, $validRelations) ? $request->relation : 'Lainnya';

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $photoPath = $this->compressAndStoreImage($request->file('photo'), 'warga-photos', 1000, 85);
        }

        Warga::create([
            'kartu_keluarga_id' => $kk->id,
            'nik' => $request->nik,
            'name' => $request->name,
            'gender' => $gender,
            'birthplace' => $request->birthplace,
            'birthdate' => $request->birthdate,
            'religion' => $request->religion ?? 'Islam',
            'job' => $request->job,
            'phone' => $request->phone,
            'relation' => $relation,
            'photo' => $photoPath,
            'is_head_of_family' => false,
        ]);

        return redirect()->route('portal-warga.profil')
            ->with('success', 'Anggota keluarga baru berhasil ditambahkan.');
    }

    /**
     * Hapus Anggota Keluarga
     */
    public function destroyAnggotaKeluarga($id)
    {
        list($user, $warga, $kk) = $this->getWargaData();

        $member = Warga::findOrFail($id);

        if (!$kk || $member->kartu_keluarga_id !== $kk->id) {
            return back()->with('error', 'Akses ditolak.');
        }

        if ($member->is_head_of_family || ($warga && $member->id === $warga->id)) {
            return back()->with('error', 'Tidak dapat menghapus data akun utama.');
        }

        if ($member->photo && Storage::disk('public')->exists($member->photo)) {
            Storage::disk('public')->delete($member->photo);
        }

        $member->delete();

        return redirect()->route('portal-warga.profil')
            ->with('success', 'Anggota keluarga berhasil dihapus.');
    }

    /**
     * Kompresi dan simpan foto bukti transfer pembayaran warga (Max 1280px & 80% JPEG Quality)
     */
    protected function compressAndStoreProof($file): string
    {
        $filename = 'proof_' . time() . '_' . Str::random(10) . '.jpg';
        $relativeDir = 'iuran-proofs';
        $storageDir = storage_path('app/public/' . $relativeDir);

        if (!file_exists($storageDir)) {
            @mkdir($storageDir, 0755, true);
        }

        $fullPath = $storageDir . '/' . $filename;

        // Coba kompresi dengan library PHP GD jika tersedia
        if (extension_loaded('gd') && function_exists('imagecreatefromjpeg')) {
            try {
                $filePath = $file->getRealPath();
                $imageInfo = @getimagesize($filePath);
                $mime = $imageInfo['mime'] ?? '';

                $sourceImage = match ($mime) {
                    'image/jpeg', 'image/jpg' => @imagecreatefromjpeg($filePath),
                    'image/png' => @imagecreatefrompng($filePath),
                    'image/webp' => function_exists('imagecreatefromwebp') ? @imagecreatefromwebp($filePath) : null,
                    default => null,
                };

                if ($sourceImage) {
                    $origWidth = imagesx($sourceImage);
                    $origHeight = imagesy($sourceImage);

                    // Resize ke resolusi proporsional jika resolusi asli sangat besar (kamera HP 48MP/12MP)
                    $maxDim = 1280;
                    if ($origWidth > $maxDim || $origHeight > $maxDim) {
                        if ($origWidth > $origHeight) {
                            $newWidth = $maxDim;
                            $newHeight = (int) round($origHeight * ($maxDim / $origWidth));
                        } else {
                            $newHeight = $maxDim;
                            $newWidth = (int) round($origWidth * ($maxDim / $origHeight));
                        }

                        $resized = imagecreatetruecolor($newWidth, $newHeight);
                        // Background putih jika gambar PNG transparan
                        $white = imagecolorallocate($resized, 255, 255, 255);
                        imagefilledrectangle($resized, 0, 0, $newWidth, $newHeight, $white);
                        imagecopyresampled($resized, $sourceImage, 0, 0, 0, 0, $newWidth, $newHeight, $origWidth, $origHeight);
                        imagejpeg($resized, $fullPath, 78);
                        imagedestroy($resized);
                    } else {
                        // Jika sudah pas dimensinya, kompres kualitas ke 80% JPEG
                        $target = imagecreatetruecolor($origWidth, $origHeight);
                        $white = imagecolorallocate($target, 255, 255, 255);
                        imagefilledrectangle($target, 0, 0, $origWidth, $origHeight, $white);
                        imagecopy($target, $sourceImage, 0, 0, 0, 0, $origWidth, $origHeight);
                        imagejpeg($target, $fullPath, 80);
                        imagedestroy($target);
                    }

                    imagedestroy($sourceImage);
                    return $relativeDir . '/' . $filename;
                }
            } catch (\Throwable $e) {
                // Abaikan jika GD error, fallback ke standar store
            }
        }

        // Fallback default Laravel storage
        return $file->store($relativeDir, 'public');
    }

    /**
     * Tentukan URL tombol "Kembali" pada kuitansi.
     *
     * Kuitansi sering dibuka di tab baru sehingga riwayat browser kosong dan
     * window.history.back() tidak bisa dipakai. Urutan: ?back= eksplisit,
     * referer yang masih host sama, lalu default sesuai mode aktif.
     */
    protected function resolveKuitansiBackUrl(Request $request, ?PembayaranIuran $pembayaran = null): string
    {
        $explicit = trim((string) $request->query('back', ''));
        if ($explicit !== '' && !preg_match('#^https?://#i', $explicit)) {
            return url($explicit);
        }

        $referer = (string) $request->headers->get('referer', '');
        if ($referer !== '') {
            $host = parse_url($referer, PHP_URL_HOST);
            $path = (string) parse_url($referer, PHP_URL_PATH);

            if ($host === $request->getHost() && $path !== '' && !str_contains($path, '/kuitansi/')) {
                return $referer;
            }
        }

        // Mode warga: kembali ke daftar tagihan pribadi
        if (session('active_portal_mode') === 'warga' || optional(Auth::user())->isWarga()) {
            return route('portal-warga.tagihan');
        }

        // Mode pengurus/admin: kembali ke halaman iuran yang sedang dikelola
        if ($pembayaran?->iuran_id) {
            return route('iuran.show', $pembayaran->iuran_id);
        }

        return route('iuran.index');
    }

    /**
     * Cetak / Tampilkan Kuitansi Resmi Pembayaran Iuran Warga (Mendukung Web View & JSON Modal)
     */
    public function kuitansi(Request $request, $id)
    {
        $pembayaran = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga', 'kartuKeluarga.wargas', 'warga', 'verifier'])->findOrFail($id);
        
        $user = Auth::user();
        // Cek izin akses: jika role warga, hanya bisa melihat kuitansi miliknya / KK-nya
        if ($user && $user->isWarga()) {
            list($u, $warga, $kk) = $this->getWargaData();
            if ($kk && $pembayaran->kartu_keluarga_id !== $kk->id) {
                if ($request->ajax() || $request->wantsJson()) {
                    return response()->json(['status' => 'error', 'message' => 'Akses ditolak.'], 403);
                }
                abort(403, 'Akses Ditolak: Anda hanya dapat melihat kuitansi iuran keluarga Anda sendiri.');
            }
        }

        // Dukung kuitansi gabungan multi-bulan (?ids=1,2,3) untuk KK yang sama
        $groupedItems = collect([$pembayaran]);
        $idsParam = trim((string) $request->query('ids', ''));
        if ($idsParam !== '') {
            $parsedIds = array_values(array_unique(array_filter(array_map('intval', explode(',', $idsParam)))));
            if (count($parsedIds) > 1) {
                $fetched = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga', 'warga', 'verifier'])
                    ->whereIn('id', $parsedIds)
                    ->where('kartu_keluarga_id', $pembayaran->kartu_keluarga_id)
                    ->whereIn('status', ['Lunas', 'Cicilan'])
                    ->get();
                if ($fetched->isNotEmpty()) {
                    $groupedItems = $fetched;
                }
            }
        }

        // Gabungkan juga transaksi lain milik KK yang sama dengan bukti bayar (proof_file) identik agar audit konsisten
        $proofFiles = $groupedItems->pluck('proof_file')->filter()->unique()->values();
        if ($proofFiles->isNotEmpty()) {
            $sameProofItems = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga', 'warga', 'verifier'])
                ->where('kartu_keluarga_id', $pembayaran->kartu_keluarga_id)
                ->whereIn('status', ['Lunas', 'Cicilan'])
                ->whereIn('proof_file', $proofFiles)
                ->get();
            if ($sameProofItems->isNotEmpty()) {
                $groupedItems = $groupedItems->merge($sameProofItems)->unique('id')->values();
            }
        }

        // Urutkan item secara kronologis (tahun & bulan)
        $groupedItems = $groupedItems->sortBy(function ($item) {
            $parsed = IuranAllocationService::parsePeriod((string) $item->period_month, $item->payment_date?->format('Y-m-d'));
            return sprintf('%04d-%02d-%06d', $parsed['year'] ?? 9999, $parsed['month'] ?? 99, $item->id);
        })->values();

        $totalAmount = (float) $groupedItems->sum('amount_paid');
        $breakdown = $groupedItems->map(function ($item) {
            $parsed = IuranAllocationService::parsePeriod((string) $item->period_month, $item->payment_date?->format('Y-m-d'));
            return [
                'id' => $item->id,
                'period' => $parsed['canonical'],
                'month' => $parsed['month'],
                'year' => $parsed['year'],
                'amount' => (float) $item->amount_paid,
                'amount_formatted' => 'Rp ' . number_format($item->amount_paid, 0, ',', '.'),
                'status' => $item->status,
                'payment_date' => $item->payment_date ? \Carbon\Carbon::parse($item->payment_date)->translatedFormat('d M Y') : '-',
            ];
        })->values();

        // Bentuk label periode yang informatif (deteksi rentang berurutan seperti "Januari 2026 s/d Mei 2026 (5 Bulan)")
        $periodSummary = $pembayaran->period_month;
        if ($breakdown->count() > 1) {
            $allHaveMonthYear = $breakdown->every(fn($b) => !empty($b['month']) && !empty($b['year']));
            $isContiguous = false;
            if ($allHaveMonthYear) {
                $indices = $breakdown->map(fn($b) => ($b['year'] * 12) + $b['month'])->values();
                $isContiguous = ($indices->unique()->count() === $indices->count())
                    && (($indices->max() - $indices->min() + 1) === $indices->count());
            }
            $periodSummary = $isContiguous
                ? ($breakdown->first()['period'] . ' s/d ' . $breakdown->last()['period'] . ' (' . $breakdown->count() . ' Bulan)')
                : ($breakdown->pluck('period')->implode(', ') . ' (' . $breakdown->count() . ' Bulan)');
        } elseif ($breakdown->count() === 1) {
            $periodSummary = $breakdown->first()['period'];
        }

        $statuses = $groupedItems->pluck('status')->unique()->values();
        if ($statuses->count() === 1) {
            $combinedStatus = $statuses->first();
        } elseif ($statuses->contains('Cicilan') && $statuses->contains('Lunas')) {
            $combinedStatus = 'Lunas & Cicilan';
        } else {
            $combinedStatus = $pembayaran->status;
        }

        $rtProfile = \Illuminate\Support\Facades\Schema::hasTable('app_settings')
            ? \Illuminate\Support\Facades\DB::table('app_settings')->first()
            : null;

        $backUrl = $this->resolveKuitansiBackUrl($request, $pembayaran);

        if ($request->ajax() || $request->wantsJson()) {
            $payerName = $pembayaran->warga?->name ?? ($pembayaran->kartuKeluarga?->kepalaKeluarga?->name ?? 'Warga');
            $houseNum = $pembayaran->kartuKeluarga?->house_number ?? ($pembayaran->kartuKeluarga?->address ?? '-');
            $rtRaw = $pembayaran->kartuKeluarga?->rt ?? ($rtProfile->rt_number ?? '02');
            $rtCode = str_pad(preg_replace('/\D/', '', (string)$rtRaw) ?: '02', 2, '0', STR_PAD_LEFT);
            $dateCode = ($pembayaran->payment_date ? \Carbon\Carbon::parse($pembayaran->payment_date) : ($pembayaran->updated_at ?? now()))->format('Ymd');
            $seqNo = str_pad($pembayaran->id, 4, '0', STR_PAD_LEFT);
            $verifierUser = $pembayaran->verifier ?? \App\Models\User::where('role', 'Bendahara')->first();
            $idsQuery = $groupedItems->count() > 1 ? ('?ids=' . $groupedItems->pluck('id')->implode(',') . '&print=1') : '?print=1';

            return response()->json([
                'status' => 'success',
                'receipt_no' => "KWT/RT{$rtCode}/{$dateCode}/{$seqNo}",
                'rt_label' => "RT {$rtCode} / RW 09",
                'title' => $pembayaran->iuran?->title ?? 'Iuran RT',
                'period_month' => $periodSummary,
                'payer_name' => $payerName,
                'house_number' => $houseNum,
                'payment_date' => $pembayaran->payment_date ? \Carbon\Carbon::parse($pembayaran->payment_date)->translatedFormat('d F Y') : now()->translatedFormat('d F Y'),
                'payment_method' => $pembayaran->payment_method,
                'amount' => $totalAmount,
                'amount_formatted' => 'Rp ' . number_format($totalAmount, 0, ',', '.'),
                'verified_by' => $verifierUser?->name ?? ($rtProfile->ketua_name ?? 'Bendahara RT'),
                'verified_role' => $verifierUser?->role ?? 'Bendahara RT',
                'payment_status' => $combinedStatus,
                'breakdown' => $breakdown,
                'print_url' => url("/portal-warga/kuitansi/{$pembayaran->id}") . $idsQuery . '&back=' . urlencode($backUrl),
                'proof_url' => $pembayaran->proof_file ? asset('storage/' . $pembayaran->proof_file) : null,
            ]);
        }

        return view('portal-warga.kuitansi', compact(
            'pembayaran',
            'rtProfile',
            'groupedItems',
            'totalAmount',
            'periodSummary',
            'combinedStatus',
            'breakdown',
            'backUrl'
        ));
    }
}
