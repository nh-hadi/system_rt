<?php

namespace App\Http\Controllers;

use App\Models\AppNotification;
use App\Models\PembayaranIuran;
use App\Models\User;
use App\Models\Warga;
use App\Models\KartuKeluarga;
use App\Models\RiwayatKas;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Schema;
use Illuminate\Database\Schema\Blueprint;

class NotifikasiController extends Controller
{
    /**
     * Halaman Pusat Notifikasi dengan Pemisahan Panel Perlu Tindakan (Pending) & Riwayat
     */
    public function index(Request $request)
    {
        $user = Auth::user();
        // Default filter ke 'pending' agar saat pertama buka langsung menampilkan yang belum/perlu tindakan
        $filter = $request->input('filter', 'pending');

        // 1. Hitung Statistik Badge Tabs & Panel
        $totalUnread = AppNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('target_role', 'Semua');
            if ($user->isPengurus()) $q->orWhere('target_role', 'Pengurus');
            if ($user->isWarga()) $q->orWhere('target_role', 'Warga');
        })->where('is_read', false)->count();

        $totalAll = AppNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('target_role', 'Semua');
            if ($user->isPengurus()) $q->orWhere('target_role', 'Pengurus');
            if ($user->isWarga()) $q->orWhere('target_role', 'Warga');
        })->count();

        $totalPendingIuran = PembayaranIuran::where('status', 'Pending')->count();
        
        $totalPendingUser = User::where('role', 'Warga')
            ->where(function ($q) {
                $q->where('status', 'Pending')
                  ->orWhereNull('status');
            })->count();

        $totalPerluTindakan = $totalPendingUser + $totalPendingIuran + $totalUnread;

        // 2. Query Data Sesuai Tab Aktif
        if ($filter === 'pending') {
            // Tampilkan semua antrean pending yang perlu tindakan
            $newUsers = User::with(['warga.kartuKeluarga.kepalaKeluarga'])
                ->where('role', 'Warga')
                ->where(function ($q) {
                    $q->where('status', 'Pending')
                      ->orWhereNull('status');
                })
                ->latest()
                ->get();

            $pendingPayments = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga', 'warga'])
                ->where('status', 'Pending')
                ->latest()
                ->get();

            $unreadNotifs = AppNotification::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('target_role', 'Semua');
                if ($user->isPengurus()) $q->orWhere('target_role', 'Pengurus');
                if ($user->isWarga()) $q->orWhere('target_role', 'Warga');
            })->where('is_read', false)->latest()->get();

            $notifications = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
        } elseif ($filter === 'iuran') {
            $pendingPayments = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga', 'warga'])
                ->where('status', 'Pending')
                ->latest()
                ->paginate(15, ['*'], 'pembayaran_page')
                ->withQueryString();
            $notifications = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
            $newUsers = collect();
            $unreadNotifs = collect();
        } elseif ($filter === 'akun_baru') {
            $newUsers = User::with(['warga.kartuKeluarga.kepalaKeluarga'])
                ->where('role', 'Warga')
                ->where(function ($q) {
                    $q->where('status', 'Pending')
                      ->orWhereNull('status');
                })
                ->latest()
                ->paginate(15, ['*'], 'user_page')
                ->withQueryString();
            $notifications = new \Illuminate\Pagination\LengthAwarePaginator([], 0, 15);
            $pendingPayments = collect();
            $unreadNotifs = collect();
        } elseif ($filter === 'unread') {
            $notifQuery = AppNotification::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('target_role', 'Semua');
                if ($user->isPengurus()) $q->orWhere('target_role', 'Pengurus');
                if ($user->isWarga()) $q->orWhere('target_role', 'Warga');
            })->where('is_read', false);

            $notifications = $notifQuery->latest()->paginate(15, ['*'], 'notif_page')->withQueryString();
            $pendingPayments = collect();
            $newUsers = collect();
            $unreadNotifs = collect();
        } else {
            // Filter 'riwayat' atau 'semua'
            $notifQuery = AppNotification::where(function ($q) use ($user) {
                $q->where('user_id', $user->id)
                  ->orWhere('target_role', 'Semua');
                if ($user->isPengurus()) $q->orWhere('target_role', 'Pengurus');
                if ($user->isWarga()) $q->orWhere('target_role', 'Warga');
            });

            $notifications = $notifQuery->latest()->paginate(15, ['*'], 'notif_page')->withQueryString();
            $pendingPayments = collect();
            $newUsers = collect();
            $unreadNotifs = collect();
        }

        return view('notifikasi.index', compact(
            'notifications',
            'filter',
            'totalUnread',
            'totalAll',
            'pendingPayments',
            'totalPendingIuran',
            'newUsers',
            'totalPendingUser',
            'totalPerluTindakan',
            'unreadNotifs'
        ));
    }

    /**
     * Verifikasi / Terima Pembayaran Iuran Warga
     */
    public function verifikasiPembayaran(Request $request, $id)
    {
        $pembayaran = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga', 'warga'])->findOrFail($id);

        $pembayaran->update([
            'status' => 'Lunas',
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
                'created_by' => Auth::id(),
            ]);
        }

        // Kirim notifikasi konfirmasi ke akun warga jika ada
        try {
            $targetUserId = null;
            if ($pembayaran->warga_id) {
                $targetUser = User::where('warga_id', $pembayaran->warga_id)->first();
                $targetUserId = $targetUser?->id;
            }

            if ($targetUserId) {
                AppNotification::create([
                    'user_id' => $targetUserId,
                    'title' => 'Pembayaran Berhasil Dikonfirmasi',
                    'message' => "Pembayaran {$pembayaran->iuran?->title} ({$pembayaran->period_month}) sebesar Rp " . number_format($pembayaran->amount_paid, 0, ',', '.') . " telah disetujui & diverifikasi oleh Bendahara RT.",
                    'type' => 'iuran',
                    'icon' => 'fas fa-circle-check',
                    'action_url' => route('portal-warga.tagihan'),
                    'is_read' => false,
                ]);
            }

            // Catat log riwayat selesai untuk Pengurus RT
            AppNotification::create([
                'target_role' => 'Pengurus',
                'title' => 'Pembayaran Iuran Dikonfirmasi (Lunas)',
                'message' => "Setoran iuran {$pembayaran->iuran?->title} ({$pembayaran->period_month}) dari KK {$kkName} sebesar Rp " . number_format($pembayaran->amount_paid, 0, ',', '.') . " telah diverifikasi & dibukukan ke Kas RT.",
                'type' => 'iuran',
                'icon' => 'fas fa-circle-check',
                'action_url' => route('iuran.pembayaran'),
                'is_read' => true,
            ]);
        } catch (\Throwable $e) {
            // Ignore error
        }

        return redirect()->back()->with('success', 'Pembayaran iuran berhasil dikonfirmasi dan dicatat ke kas RT.');
    }

    /**
     * Tolak Pembayaran Iuran Warga
     */
    public function tolakPembayaran(Request $request, $id)
    {
        $pembayaran = PembayaranIuran::with(['iuran', 'kartuKeluarga.kepalaKeluarga', 'warga'])->findOrFail($id);
        $kkName = $pembayaran->kartuKeluarga?->kepalaKeluarga?->name ?? 'Warga';

        $alasan = $request->input('alasan', 'Bukti transfer tidak valid atau dana belum masuk ke rekening kas RT.');

        $pembayaran->update([
            'status' => 'Ditolak',
        ]);

        // Kirim notifikasi penolakan ke warga & log pengurus
        try {
            $targetUserId = null;
            if ($pembayaran->warga_id) {
                $targetUser = User::where('warga_id', $pembayaran->warga_id)->first();
                $targetUserId = $targetUser?->id;
            }

            if ($targetUserId) {
                AppNotification::create([
                    'user_id' => $targetUserId,
                    'title' => 'Pembayaran Iuran Ditolak',
                    'message' => "Pengajuan pembayaran {$pembayaran->iuran?->title} ({$pembayaran->period_month}) ditolak oleh Pengurus RT. Alasan: {$alasan}",
                    'type' => 'iuran',
                    'icon' => 'fas fa-triangle-exclamation',
                    'action_url' => route('portal-warga.tagihan'),
                    'is_read' => false,
                ]);
            }

            // Catat log penolakan di riwayat pengurus
            AppNotification::create([
                'target_role' => 'Pengurus',
                'title' => 'Pembayaran Iuran Ditolak',
                'message' => "Pengajuan pembayaran {$pembayaran->iuran?->title} ({$pembayaran->period_month}) dari KK {$kkName} telah ditolak. Alasan: {$alasan}",
                'type' => 'iuran',
                'icon' => 'fas fa-times-circle',
                'action_url' => route('iuran.pembayaran'),
                'is_read' => true,
            ]);
        } catch (\Throwable $e) {
            // Ignore error
        }

        return redirect()->back()->with('success', 'Pengajuan pembayaran iuran telah ditolak.');
    }

    /**
     * Verifikasi / Terima Akun Warga Baru & Masukkan ke Data Warga RT
     */
    public function verifikasiAkun(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $wargaId = $user->warga_id;
        $warga = null;

        if ($wargaId) {
            $warga = Warga::find($wargaId);
        }

        // Cek jika warga belum tertaut tapi NIK cocok
        if (!$warga && !empty($user->nik)) {
            $warga = Warga::all()->first(function ($w) use ($user) {
                return $w->nik === $user->nik;
            });
        }

        $houseNumber = $user->house_number ?: 'Belum Diatur';
        $appSetting = Schema::hasTable('app_settings') ? \Illuminate\Support\Facades\DB::table('app_settings')->first() : null;
        $defaultAddress = $appSetting?->address ?: 'Lingkungan RT Digital';
        $defaultRtRw = ($appSetting && !empty($appSetting->rt_number) && !empty($appSetting->rw_number))
            ? "RT {$appSetting->rt_number} / RW {$appSetting->rw_number}"
            : 'RT 02 / RW 09';

        $rtRw = (!empty($user->rt) && !empty($user->rw))
            ? "{$user->rt} / {$user->rw}"
            : (!empty($user->rt) ? "{$user->rt} / RW 09" : $defaultRtRw);

        // Jika warga belum ada di data kependudukan RT, buatkan KK & Warga baru otomatis
        if (!$warga) {
            // Cari KK yang sudah ada berdasarkan nomor rumah/blok atau buat baru
            $kk = KartuKeluarga::where('house_number', $houseNumber)->first();
            if (!$kk) {
                $generatedNoKk = '3201' . date('ymd') . random_int(1000, 9999);
                $kk = KartuKeluarga::create([
                    'no_kk' => $generatedNoKk,
                    'house_number' => $houseNumber,
                    'residence_status' => 'Tetap',
                    'status_ekonomi' => 'Mampu',
                    'address' => $defaultAddress,
                    'rt_rw' => $rtRw,
                ]);
            }

            $isHead = !$kk->wargas()->where('is_head_of_family', true)->exists();

            $warga = Warga::create([
                'kartu_keluarga_id' => $kk->id,
                'nik' => $user->nik ?: ('3201' . random_int(100000000000, 999999999999)),
                'name' => $user->name,
                'phone' => $user->phone,
                'gender' => $request->input('gender', 'L'),
                'religion' => $request->input('religion', 'Islam'),
                'relation' => $isHead ? 'Kepala Keluarga' : 'Anggota',
                'is_head_of_family' => $isHead,
            ]);
        } else {
            // Sinkronkan data warga dengan data terkini yang didaftarkan
            $warga->update([
                'name' => $user->name ?: $warga->name,
                'phone' => $user->phone ?: $warga->phone,
                'nik' => $user->nik ?: $warga->nik,
            ]);

            // Jika KK belum memiliki nomor rumah atau berbeda, perbarui
            if ($warga->kartuKeluarga) {
                if (empty($warga->kartuKeluarga->house_number) || $warga->kartuKeluarga->house_number === 'Belum Diatur') {
                    $warga->kartuKeluarga->update(['house_number' => $houseNumber]);
                }
            }
        }

        // Tautkan user ke data warga dan aktifkan
        // Data NIK & No. Rumah/Blok dihapus/dibersihkan dari tabel users karena sudah pindah permanen ke tabel wargas & kartu_keluargas
        $user->update([
            'warga_id' => $warga->id,
            'status' => 'Aktif',
            'email_verified_at' => $user->email_verified_at ?: now(),
            'nik' => null,
            'house_number' => null,
        ]);

        // Kirim notifikasi selamat datang ke akun warga & catat ke riwayat pengurus
        try {
            AppNotification::create([
                'user_id' => $user->id,
                'title' => 'Akun Warga Telah Diverifikasi & Aktif',
                'message' => "Selamat! Akun Anda atas nama {$user->name} telah diverifikasi dan resmi terdaftar di Data Warga RT 02 / RW 09. Anda kini memiliki akses penuh ke Portal Warga.",
                'type' => 'akun_baru',
                'icon' => 'fas fa-circle-check',
                'action_url' => route('dashboard'),
                'is_read' => false,
            ]);

            // Riwayat untuk Pengurus RT
            AppNotification::create([
                'target_role' => 'Pengurus',
                'title' => 'Pendaftaran Akun Dikonfirmasi (Aktif)',
                'message' => "Pendaftaran akun warga atas nama '{$user->name}' ({$user->email}) telah disetujui, diaktifkan, dan otomatis terhubung ke Data Kependudukan RT.",
                'type' => 'akun_baru',
                'icon' => 'fas fa-user-check',
                'action_url' => route('warga.index'),
                'is_read' => true,
            ]);
        } catch (\Throwable $e) {
            // Ignore error
        }

        return redirect()->back()->with('success', "Akun warga atas nama '{$user->name}' berhasil dikonfirmasi, diaktifkan, dan otomatis masuk ke Data Warga RT.");
    }

    /**
     * Tolak Akun Warga Baru
     */
    public function tolakAkun(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $userName = $user->name;
        $userEmail = $user->email;

        // Bersihkan notifikasi terkait jika ada
        try {
            AppNotification::where('user_id', $user->id)->delete();

            // Catat log riwayat penolakan akun untuk pengurus
            AppNotification::create([
                'target_role' => 'Pengurus',
                'title' => 'Pendaftaran Akun Ditolak',
                'message' => "Pendaftaran akun atas nama '{$userName}' ({$userEmail}) telah ditolak dan data akun dihapus dari sistem.",
                'type' => 'akun_baru',
                'icon' => 'fas fa-user-xmark',
                'action_url' => null,
                'is_read' => true,
            ]);
        } catch (\Throwable $e) {
            // Ignore error
        }

        // Hapus akun warga yang ditolak dari database
        $user->delete();

        return redirect()->back()->with('success', "Pendaftaran akun '{$userName}' telah ditolak dan data akun berhasil dihapus dari sistem.");
    }

    /**
     * Tandai notifikasi sudah dibaca & buka link aksi
     */
    public function markAsRead($id)
    {
        $user = Auth::user();

        $notif = AppNotification::findOrFail($id);

        // Verifikasi kepemilikan
        if ($notif->user_id === $user->id || 
            $notif->target_role === 'Semua' || 
            ($notif->target_role === 'Pengurus' && $user->isPengurus()) ||
            ($notif->target_role === 'Warga' && $user->isWarga())) {
            
            $notif->update([
                'is_read' => true,
                'read_at' => now(),
            ]);

            if ($notif->action_url) {
                return redirect($notif->action_url);
            }
        }

        return back()->with('success', 'Notifikasi telah ditandai sudah dibaca.');
    }

    /**
     * Tandai semua notifikasi pengguna sebagai sudah dibaca
     */
    public function markAllAsRead()
    {
        $user = Auth::user();

        AppNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('target_role', 'Semua');
            if ($user->isPengurus()) $q->orWhere('target_role', 'Pengurus');
            if ($user->isWarga()) $q->orWhere('target_role', 'Warga');
        })->where('is_read', false)->update([
            'is_read' => true,
            'read_at' => now(),
        ]);

        return back()->with('success', 'Semua notifikasi telah ditandai sudah dibaca.');
    }

    /**
     * Hapus notifikasi
     */
    public function destroy($id)
    {
        $notif = AppNotification::findOrFail($id);
        $notif->delete();

        return back()->with('success', 'Notifikasi berhasil dihapus.');
    }

    /**
     * Endpoint API JSON untuk Popover Topbar
     */
    public function getUnreadJson()
    {
        $user = Auth::user();

        if (!$user) {
            return response()->json(['count' => 0, 'notifications' => []]);
        }

        $notifications = AppNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('target_role', 'Semua');
            if ($user->isPengurus()) $q->orWhere('target_role', 'Pengurus');
            if ($user->isWarga()) $q->orWhere('target_role', 'Warga');
        })->latest()->take(5)->get();

        $unreadCount = AppNotification::where(function ($q) use ($user) {
            $q->where('user_id', $user->id)
              ->orWhere('target_role', 'Semua');
            if ($user->isPengurus()) $q->orWhere('target_role', 'Pengurus');
            if ($user->isWarga()) $q->orWhere('target_role', 'Warga');
        })->where('is_read', false)->count();

        if ($user->isPengurus()) {
            $unreadCount += User::where('role', 'Warga')->where(function ($q) {
                $q->where('status', 'Pending')->orWhereNull('status');
            })->count();
            $unreadCount += PembayaranIuran::where('status', 'Pending')->count();
        }

        return response()->json([
            'count' => $unreadCount,
            'notifications' => $notifications->map(function ($n) {
                return [
                    'id' => $n->id,
                    'title' => $n->title,
                    'message' => $n->message,
                    'icon' => $n->icon,
                    'action_url' => $n->action_url,
                    'is_read' => $n->is_read,
                    'time_ago' => $n->created_at ? $n->created_at->diffForHumans() : '',
                ];
            }),
        ]);
    }

    /**
     * Pastikan tabel dan kolom yang dibutuhkan tersedia
     */
    protected function ensureTableExists(): void
    {
        if (!Schema::hasTable('app_notifications')) {
            Schema::create('app_notifications', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('user_id')->nullable();
                $table->string('target_role', 50)->nullable();
                $table->string('type', 50)->default('pesan');
                $table->string('title');
                $table->text('message');
                $table->string('icon', 100)->default('fas fa-bell');
                $table->string('action_url')->nullable();
                $table->boolean('is_read')->default(false);
                $table->timestamp('read_at')->nullable();
                $table->timestamps();
            });
        }

        // Pastikan kolom status ada di tabel users
        if (Schema::hasTable('users') && !Schema::hasColumn('users', 'status')) {
            try {
                Schema::table('users', function (Blueprint $table) {
                    $table->string('status', 20)->default('Aktif')->after('role');
                });
            } catch (\Throwable $e) {
                // Ignore if already exists
            }
        }
    }

    /**
     * Seed sampel notifikasi awal untuk pengurus dan warga jika tabel kosong
     */
    protected function seedSampleNotificationsIfEmpty(): void
    {
        try {
            if (AppNotification::count() === 0) {
                // Notifikasi untuk Pengurus RT
                AppNotification::create([
                    'target_role' => 'Pengurus',
                    'type' => 'surat',
                    'title' => 'Pengajuan Surat Pengantar Baru',
                    'message' => 'Bapak Budi Santoso mengajukan permohonan Surat Pengantar Domisili baru.',
                    'icon' => 'fas fa-file-signature',
                    'action_url' => url('/surat'),
                    'is_read' => false,
                ]);

                AppNotification::create([
                    'target_role' => 'Pengurus',
                    'type' => 'iuran',
                    'title' => 'Konfirmasi Pembayaran Iuran Baru',
                    'message' => 'Warga telah mengunggah bukti bayar iuran bulanan dan menunggu konfirmasi Bendahara.',
                    'icon' => 'fas fa-wallet',
                    'action_url' => route('notifikasi.index', ['filter' => 'iuran']),
                    'is_read' => false,
                ]);

                AppNotification::create([
                    'target_role' => 'Pengurus',
                    'type' => 'akun_baru',
                    'title' => 'Pendaftaran Akun Warga Baru',
                    'message' => 'Terdapat warga baru yang mendaftarkan akun di portal warga dan membutuhkan verifikasi.',
                    'icon' => 'fas fa-user-plus',
                    'action_url' => route('notifikasi.index', ['filter' => 'akun_baru']),
                    'is_read' => false,
                ]);

                // Notifikasi untuk Warga
                AppNotification::create([
                    'target_role' => 'Warga',
                    'type' => 'pengumuman',
                    'title' => 'Pengumuman Resmi Pengurus RT',
                    'message' => 'Jadwal kerja bakti serentak telah ditetapkan untuk hari Minggu pagi.',
                    'icon' => 'fas fa-bullhorn',
                    'action_url' => url('/pengumuman'),
                    'is_read' => false,
                ]);
            }
        } catch (\Throwable $e) {
            // Ignore error
        }
    }
}
