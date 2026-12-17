<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\File;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\WargaController;
use App\Http\Controllers\HouseController;
use App\Http\Controllers\PengurusController;
use App\Http\Controllers\IuranController;
use App\Http\Controllers\RiwayatKasController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\SuratController;
use App\Http\Controllers\LogKeamananController;
use App\Http\Controllers\PesanController;
use App\Http\Controllers\NotifikasiController;
use App\Http\Controllers\PortalWargaController;
use App\Http\Controllers\PengaturanController;

/*
|--------------------------------------------------------------------------
| Web Routes - Sistem RT
|--------------------------------------------------------------------------
*/

// Rute Autentikasi Pengguna (Tamu / Guest Only)
Route::middleware('guest')->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login'])->name('login.post');
    Route::get('/register', [AuthController::class, 'showRegisterForm'])->name('register');
    Route::post('/register', [AuthController::class, 'register'])->name('register.post');
    Route::get('/captcha-refresh', [AuthController::class, 'refreshCaptcha'])->name('captcha.refresh');
});

// Rute Logout Aman (Wajib Login & CSRF Protected)
Route::post('/logout', [AuthController::class, 'logout'])->name('logout')->middleware('auth');

// Rute Beranda Utama RT (Tamu/Googlebot langsung melihat Login tanpa redirect, Pengguna login melihat Dashboard)
Route::get('/', function (\Illuminate\Http\Request $request) {
    if (\Illuminate\Support\Facades\Auth::check()) {
        $user = \Illuminate\Support\Facades\Auth::user();
        return ($user && $user->isWarga())
            ? redirect()->route('portal-warga.index')
            : redirect()->route('dashboard');
    }
    return app(AuthController::class)->showLoginForm($request);
})->name('home');

// Seluruh Rute Internal Sistem RT (Diproteksi Ketat oleh Middleware Auth)
Route::middleware(['auth'])->group(function () {
    
    // Switch Mode Tampilan (Mode Pengurus <-> Mode Warga untuk Pengurus & Admin)
    Route::get('/switch-mode/{mode}', [DashboardController::class, 'switchMode'])->name('switch-mode');

    // Dashboard Utama RT (Diproteksi menu: dashboard)
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Portal Khusus Warga RT (Diproteksi menu masing-masing)
    Route::prefix('portal-warga')->name('portal-warga.')->group(function () {
        Route::get('/', [PortalWargaController::class, 'index'])->name('index')->middleware('menu.permission:dashboard,portal_warga');
        
        // Tagihan Iuran Warga (Diproteksi menu: tagihan_saya / iuran / portal_warga)
        Route::get('/tagihan', [PortalWargaController::class, 'tagihan'])->name('tagihan')->middleware('menu.permission:tagihan_saya,iuran,portal_warga');
        Route::post('/tagihan/bayar', [PortalWargaController::class, 'storePayment'])->name('tagihan.bayar')->middleware('menu.permission:tagihan_saya,iuran,portal_warga');
        Route::post('/bayar', [PortalWargaController::class, 'storePayment'])->name('bayar')->middleware('menu.permission:tagihan_saya,iuran,portal_warga');
        Route::get('/kuitansi/{id}', [PortalWargaController::class, 'kuitansi'])->name('kuitansi')->middleware('menu.permission:tagihan_saya,iuran,portal_warga');
        
        // Pengumuman Portal Warga (Diproteksi menu: pengumuman)
        Route::get('/pengumuman', [PortalWargaController::class, 'pengumuman'])->name('pengumuman')->middleware('menu.permission:pengumuman');
        
        // Profil Akun Saya (Diproteksi menu: profil)
        Route::get('/profil', [PortalWargaController::class, 'profil'])->name('profil')->middleware('menu.permission:profil');
        Route::post('/profil/update', [PortalWargaController::class, 'updateProfil'])->name('profil.update')->middleware('menu.permission:profil');
        Route::post('/profil/password', [PortalWargaController::class, 'updatePassword'])->name('profil.password')->middleware('menu.permission:profil');
        Route::post('/profil/photo', [PortalWargaController::class, 'updatePhoto'])->name('profil.photo')->middleware('menu.permission:profil');
        Route::post('/anggota-keluarga/store', [PortalWargaController::class, 'storeAnggotaKeluarga'])->name('anggota.store')->middleware('menu.permission:profil');
        Route::delete('/anggota-keluarga/{id}', [PortalWargaController::class, 'destroyAnggotaKeluarga'])->name('anggota.destroy')->middleware('menu.permission:profil');
    });

    // Modul Menu Khusus: Tagihan Saya (Bisa diakses oleh semua warga, pengurus, & admin untuk bayar iuran pribadi)
    Route::prefix('tagihan-saya')->name('tagihan-saya.')->middleware('menu.permission:tagihan_saya,iuran,portal_warga')->group(function () {
        Route::get('/', [PortalWargaController::class, 'tagihan'])->name('index');
        Route::post('/bayar', [PortalWargaController::class, 'storePayment'])->name('bayar');
        Route::get('/kuitansi/{id}', [PortalWargaController::class, 'kuitansi'])->name('kuitansi');
    });

    // Modul Warga & Kartu Keluarga (KK)
    Route::prefix('warga')->name('warga.')->group(function () {
        // Cetak Kartu Iuran PDF (Bisa diakses Pengurus/Admin dan Warga untuk KK-nya sendiri)
        Route::get('/kartu-iuran-pdf/{id}', [WargaController::class, 'cetakKartuIuranPdf'])
            ->name('kartu-iuran-pdf')
            ->middleware('menu.permission:warga,iuran,tagihan_saya,portal_warga');

        Route::middleware('menu.permission:warga')->group(function () {
            Route::get('/', [WargaController::class, 'index'])->name('index');
            Route::get('/cetak-data', [WargaController::class, 'cetakDataWarga'])->name('cetak-data');
            Route::get('/create', [WargaController::class, 'create'])->name('create');
            Route::post('/store', [WargaController::class, 'store'])->name('store');
            Route::get('/show/{id}', [WargaController::class, 'show'])->name('show');
            Route::get('/add-member/{id}', [WargaController::class, 'addMember'])->name('add-member');
            Route::post('/store-member/{id}', [WargaController::class, 'storeMember'])->name('store-member');
            Route::get('/edit/{id}', [WargaController::class, 'edit'])->name('edit');
            Route::put('/update/{id}', [WargaController::class, 'update'])->name('update');
            Route::match(['DELETE', 'POST'], '/destroy/{id}', [WargaController::class, 'destroy'])->name('destroy');
            Route::post('/end-residency/{id}', [WargaController::class, 'endResidency'])->name('end-residency');
        });
    });

    // Modul Master Rumah (Unit) - Sumber data utama alamat & akun login hunian
    Route::prefix('master-rumah')->name('houses.')->middleware('menu.permission:houses')->group(function () {
        Route::get('/', [HouseController::class, 'index'])->name('index');
        Route::get('/create', [HouseController::class, 'create'])->name('create');
        Route::post('/store', [HouseController::class, 'store'])->name('store');
        Route::post('/generate-blok', [HouseController::class, 'generateBlock'])->name('generate-block');
        Route::get('/{house}', [HouseController::class, 'show'])->name('show');
        Route::get('/{house}/edit', [HouseController::class, 'edit'])->name('edit');
        Route::put('/{house}', [HouseController::class, 'update'])->name('update');
        Route::post('/{house}/reset-password', [HouseController::class, 'resetPassword'])->name('reset-password');
        Route::post('/{house}/toggle-active', [HouseController::class, 'toggleActive'])->name('toggle-active');
        Route::delete('/{house}', [HouseController::class, 'destroy'])->name('destroy');
        Route::post('/{house}/penyewa', [HouseController::class, 'assignTenant'])->name('assign-tenant');
        Route::post('/{house}/akhiri-sewa', [HouseController::class, 'endTenancy'])->name('end-tenancy');
    });

    // Modul Bagan Kepengurusan RT (Diproteksi menu: bagan_pengurus)
    Route::get('/bagan-pengurus', [PengurusController::class, 'bagan'])->name('bagan-pengurus')->middleware('menu.permission:bagan_pengurus');

    // Modul Pengurus RT (Diproteksi menu: pengurus)
    Route::prefix('pengurus')->name('pengurus.')->middleware('menu.permission:pengurus')->group(function () {
        Route::get('/', [PengurusController::class, 'index'])->name('index');
        Route::get('/bagan', [PengurusController::class, 'bagan'])->name('bagan')->middleware('menu.permission:bagan_pengurus');
        Route::get('/create', [PengurusController::class, 'create'])->name('create');
        Route::post('/store', [PengurusController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [PengurusController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [PengurusController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [PengurusController::class, 'destroy'])->name('destroy');
Route::post('/restore/{id}', [PengurusController::class, 'restore'])->name('restore');
        Route::post('/sync-roles', [PengurusController::class, 'syncAllRoles'])->name('sync-roles');
    });

    // Modul Keuangan & Iuran RT (Diproteksi menu: iuran)
    Route::get('/iuran/payment-allocation-data/{id}', [IuranController::class, 'getAllocationData'])
        ->name('iuran.allocation-data')
        ->middleware('menu.permission:iuran,notifikasi');

    Route::prefix('iuran')->name('iuran.')->middleware('menu.permission:iuran')->group(function () {
        Route::get('/', [IuranController::class, 'index'])->name('index');
        Route::get('/create', [IuranController::class, 'create'])->name('create');
        Route::post('/store', [IuranController::class, 'store'])->name('store');
        Route::get('/show/{id}', [IuranController::class, 'show'])->name('show');
        Route::post('/store-payment/{id}', [IuranController::class, 'storePayment'])->name('store-payment');
        Route::post('/billing-start/{id}', [IuranController::class, 'updateBillingStart'])->name('billing-start');
        Route::post('/year-rate/{id}', [IuranController::class, 'updateYearRate'])->name('year-rate');
        Route::post('/years', [IuranController::class, 'storeYear'])->name('years.store');
        Route::post('/years/{id}/toggle-close', [IuranController::class, 'toggleYearClose'])->name('years.toggle-close');
        Route::delete('/years/{id}', [IuranController::class, 'destroyYear'])->name('years.destroy');
        Route::post('/verify-payment/{id}', [IuranController::class, 'verifyPayment'])->name('verify-payment');
        Route::post('/reject-payment/{id}', [IuranController::class, 'rejectPayment'])->name('reject-payment');
        Route::put('/payment/{id}', [IuranController::class, 'updatePayment'])->name('payment.update');
        Route::delete('/payment/{id}', [IuranController::class, 'destroyPayment'])->name('payment.destroy');
        Route::delete('/destroy/{id}', [IuranController::class, 'destroy'])->name('destroy');
    });

    // Modul Riwayat Kas RT (Diproteksi menu: riwayat_kas)
    Route::prefix('riwayat-kas')->name('riwayat-kas.')->middleware('menu.permission:riwayat_kas')->group(function () {
        Route::get('/', [RiwayatKasController::class, 'index'])->name('index');
        Route::get('/cetak-pdf', [RiwayatKasController::class, 'cetakPdf'])->name('cetak-pdf');
        Route::get('/cetak-pendapatan', [RiwayatKasController::class, 'cetakPendapatanPdf'])->name('cetak-pendapatan');
        Route::get('/cetak-status-warga', [RiwayatKasController::class, 'cetakStatusWargaPdf'])->name('cetak-status-warga');
        Route::get('/cetak-bkk/{id}', [RiwayatKasController::class, 'cetakBkk'])->name('cetak-bkk');
        Route::post('/store', [RiwayatKasController::class, 'store'])->name('store');
        Route::put('/update/{id}', [RiwayatKasController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [RiwayatKasController::class, 'destroy'])->name('destroy');
    });

    // Modul Pengumuman RT (Diproteksi menu: pengumuman)
    Route::prefix('pengumuman')->name('pengumuman.')->middleware('menu.permission:pengumuman')->group(function () {
        Route::get('/', [PengumumanController::class, 'index'])->name('index');
        Route::post('/store', [PengumumanController::class, 'store'])->name('store');
        Route::post('/toggle-pin/{id}', [PengumumanController::class, 'togglePin'])->name('toggle-pin');
        Route::put('/update/{id}', [PengumumanController::class, 'update'])->name('update');
        Route::delete('/destroy/{id}', [PengumumanController::class, 'destroy'])->name('destroy');
    });

    // Modul Layanan Surat Pengantar RT (Diproteksi menu: surat)
    Route::prefix('surat')->name('surat.')->middleware('menu.permission:surat')->group(function () {
        Route::get('/', [SuratController::class, 'index'])->name('index');
        Route::get('/create', [SuratController::class, 'create'])->name('create');
        Route::post('/store', [SuratController::class, 'store'])->name('store');
        Route::get('/edit/{id}', [SuratController::class, 'edit'])->name('edit');
        Route::put('/update/{id}', [SuratController::class, 'update'])->name('update');
        Route::post('/approve/{id}', [SuratController::class, 'approve'])->name('approve');
        Route::post('/reject/{id}', [SuratController::class, 'reject'])->name('reject');
        Route::delete('/cancel/{id}', [SuratController::class, 'cancel'])->name('cancel');
        Route::get('/print/{id}', [SuratController::class, 'print'])->name('print');
    });

    // Modul Log Keamanan & Audit Login (Diproteksi menu: log_keamanan)
    Route::prefix('log-keamanan')->name('log-keamanan.')->middleware('menu.permission:log_keamanan')->group(function () {
        Route::get('/', [LogKeamananController::class, 'index'])->name('index');
        Route::delete('/clear', [LogKeamananController::class, 'clear'])->name('clear');
    });

    // Modul Pesan & Aspirasi (Diarahkan ke Pusat Notifikasi & Chat)
    Route::prefix('pesan')->name('pesan.')->group(function () {
        Route::get('/', function() { return redirect()->route('notifikasi.index'); })->name('index');
        Route::get('/create', function() { return redirect()->route('notifikasi.index'); })->name('create');
        Route::post('/store', [PesanController::class, 'store'])->name('store');
        Route::get('/show/{id}', function() { return redirect()->route('notifikasi.index'); })->name('show');
        Route::post('/reply/{id}', [PesanController::class, 'reply'])->name('reply');
        Route::delete('/destroy/{id}', [PesanController::class, 'destroy'])->name('destroy');
    });

    // Modul Pusat Notifikasi & Chat Audit RT
    Route::prefix('notifikasi')->name('notifikasi.')->group(function () {
        Route::get('/', [NotifikasiController::class, 'index'])->name('index');
        Route::post('/send-message', [NotifikasiController::class, 'sendMessage'])->name('send-message');
        Route::get('/poll-messages/{userId?}', [NotifikasiController::class, 'pollMessages'])->name('poll-messages');
        Route::post('/mark-read/{userId?}', [NotifikasiController::class, 'markThreadAsRead'])->name('mark-read');
        Route::get('/read/{id}', [NotifikasiController::class, 'markAsRead'])->name('read');
        Route::post('/mark-all', [NotifikasiController::class, 'markAllAsRead'])->name('mark-all');
        Route::delete('/destroy/{id}', [NotifikasiController::class, 'destroy'])->name('destroy');
        Route::delete('/clear-chat/{userId?}', [NotifikasiController::class, 'clearChatHistory'])->name('clear-chat');
        Route::match(['get', 'post'], '/start-chat', [NotifikasiController::class, 'startChat'])->name('start-chat');
        Route::get('/unread-json', [NotifikasiController::class, 'getUnreadJson'])->name('unread-json');
        
        // Aksi langsung dari Notifikasi
        Route::post('/verifikasi-pembayaran/{id}', [NotifikasiController::class, 'verifikasiPembayaran'])->name('verifikasi-pembayaran');
        Route::post('/tolak-pembayaran/{id}', [NotifikasiController::class, 'tolakPembayaran'])->name('tolak-pembayaran');
        Route::post('/verifikasi-akun/{id}', [NotifikasiController::class, 'verifikasiAkun'])->name('verifikasi-akun');
        Route::post('/tolak-akun/{id}', [NotifikasiController::class, 'tolakAkun'])->name('tolak-akun');
    });

    // Modul Pengaturan Sistem, Bank & Metode Pembayaran RT (Diproteksi menu: pengaturan)
    Route::prefix('pengaturan')->name('pengaturan.')->middleware('menu.permission:pengaturan')->group(function () {
        Route::get('/', [PengaturanController::class, 'index'])->name('index');
        Route::post('/metode', [PengaturanController::class, 'storeMethod'])->name('metode.store');
        Route::put('/metode/{id}', [PengaturanController::class, 'updateMethod'])->name('metode.update');
        Route::post('/metode/{id}/toggle', [PengaturanController::class, 'toggleMethodStatus'])->name('metode.toggle');
        Route::delete('/metode/{id}', [PengaturanController::class, 'destroyMethod'])->name('metode.destroy');
        Route::post('/profil-rt', [PengaturanController::class, 'updateRtProfile'])->name('profil-rt.update');
        
        // Manajemen Master Wilayah RT & RW & Blok
        Route::post('/master-rt', [PengaturanController::class, 'storeMasterRt'])->name('master-rt.store');
        Route::delete('/master-rt/{id}', [PengaturanController::class, 'destroyMasterRt'])->name('master-rt.destroy');
        Route::post('/master-rw', [PengaturanController::class, 'storeMasterRw'])->name('master-rw.store');
        Route::delete('/master-rw/{id}', [PengaturanController::class, 'destroyMasterRw'])->name('master-rw.destroy');
        Route::post('/master-blok', [PengaturanController::class, 'storeMasterBlok'])->name('master-blok.store');
        Route::delete('/master-blok/{id}', [PengaturanController::class, 'destroyMasterBlok'])->name('master-blok.destroy');
        Route::post('/master-rumah', [PengaturanController::class, 'storeMasterRumah'])->name('master-rumah.store');
        Route::delete('/master-rumah/{id}', [PengaturanController::class, 'destroyMasterRumah'])->name('master-rumah.destroy');

        Route::post('/surat-template', [PengaturanController::class, 'storeSuratTemplate'])->name('surat-template.store');
        Route::put('/surat-template/{id}', [PengaturanController::class, 'updateSuratTemplate'])->name('surat-template.update');
        Route::post('/surat-template/{id}/toggle', [PengaturanController::class, 'toggleSuratTemplate'])->name('surat-template.toggle');
        Route::delete('/surat-template/{id}', [PengaturanController::class, 'destroySuratTemplate'])->name('surat-template.destroy');
    });

    // Modul Manajemen Hak Akses & Role Menu (Diproteksi menu: hak_akses / Super Admin)
    Route::prefix('hak-akses')->name('hak-akses.')->middleware('menu.permission:hak_akses')->group(function () {
        Route::get('/', [\App\Http\Controllers\RolePermissionController::class, 'index'])->name('index');
        Route::post('/matrix', [\App\Http\Controllers\RolePermissionController::class, 'updateMatrix'])->name('update-matrix');
        Route::post('/toggle-maintenance', [\App\Http\Controllers\RolePermissionController::class, 'toggleMaintenance'])->name('toggle-maintenance');
        Route::post('/role', [\App\Http\Controllers\RolePermissionController::class, 'storeRole'])->name('role.store');
        Route::match(['DELETE', 'POST'], '/role/{id}', [\App\Http\Controllers\RolePermissionController::class, 'destroyRole'])->name('role.destroy');
        Route::post('/user/{id}/role', [\App\Http\Controllers\RolePermissionController::class, 'updateUserRole'])->name('user.update-role');
    });

});

