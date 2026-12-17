<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Cache;

class RolePermission extends Model
{
    use HasFactory;

    protected $table = 'role_permissions';

    protected $fillable = [
        'role',
        'display_name',
        'description',
        'permissions',
        'is_system',
    ];

    protected $casts = [
        'permissions' => 'array',
        'is_system'   => 'boolean',
    ];

    /**
     * Daftar seluruh menu & modul dalam Sistem RT
     */
    public static function getSystemMenus(): array
    {
        return [
            'dashboard' => [
                'name'        => 'Dashboard Utama',
                'icon'        => 'fas fa-home',
                'category'    => 'Utama',
                'description' => 'Ringkasan statistik RT, total iuran, warga, dan grafik',
            ],
            'warga' => [
                'name'        => 'Data Warga & KK',
                'icon'        => 'fas fa-users',
                'category'    => 'Kependudukan',
                'description' => 'Kelola data Kartu Keluarga (KK) dan anggota warga RT',
            ],
            'houses' => [
                'name'        => 'Master Rumah',
                'icon'        => 'fas fa-house-chimney',
                'category'    => 'Kependudukan',
                'description' => 'Kelola unit rumah, pemilik, penyewa, akun login hunian, & riwayat huni',
            ],
            'pengurus' => [
                'name'        => 'Data Pengurus RT',
                'icon'        => 'fas fa-user-shield',
                'category'    => 'Kependudukan',
                'description' => 'Kelola susunan struktur organisasi pengurus RT',
            ],
            'bagan_pengurus' => [
                'name'        => 'Bagan Kepengurusan RT',
                'icon'        => 'fas fa-sitemap',
                'category'    => 'Kependudukan',
                'description' => 'Bagan pohon visual dan struktur hierarki kepengurusan RT',
            ],
            'iuran' => [
                'name'        => 'Keuangan & Iuran RT',
                'icon'        => 'fas fa-wallet',
                'category'    => 'Keuangan',
                'description' => 'Kelola tagihan, verifikasi pembayaran, & kartu iuran warga',
            ],
            'tagihan_saya' => [
                'name'        => 'Tagihan Saya',
                'icon'        => 'fas fa-receipt',
                'category'    => 'Keuangan',
                'description' => 'Menu bayar iuran & cek riwayat tagihan pribadi/keluarga saya',
            ],
            'riwayat_kas' => [
                'name'        => 'Riwayat Kas & Laporan',
                'icon'        => 'fas fa-history',
                'category'    => 'Keuangan',
                'description' => 'Buku kas penerimaan & pengeluaran, cetak PDF rekap kas',
            ],
            'pengumuman' => [
                'name'        => 'Pengumuman & Agenda',
                'icon'        => 'fas fa-bullhorn',
                'category'    => 'Informasi',
                'description' => 'Publikasi info warga, jadwal kegiatan, dan poster agenda',
            ],
            'surat' => [
                'name'        => 'Layanan Surat RT',
                'icon'        => 'fas fa-file-signature',
                'category'    => 'Pelayanan',
                'description' => 'Persetujuan (approval) surat pengantar permohonan warga',
            ],
            'notifikasi' => [
                'name'        => 'Notifikasi & Chat RT',
                'icon'        => 'fas fa-comments-dollar',
                'category'    => 'Komunikasi',
                'description' => 'Pusat notifikasi, chat pesan aspirasi warga, agenda, & verifikasi',
            ],
            'log_keamanan' => [
                'name'        => 'Log Keamanan & Audit',
                'icon'        => 'fas fa-shield-halved',
                'category'    => 'Sistem',
                'description' => 'Rekam jejak aktivitas login, IP address, & audit keamanan',
            ],
            'pengaturan' => [
                'name'        => 'Pengaturan Bank & RT',
                'icon'        => 'fas fa-sliders',
                'category'    => 'Sistem',
                'description' => 'Konfigurasi rekening RT, QRIS, & profil lingkungan',
            ],
            'hak_akses' => [
                'name'        => 'Manajemen Hak Akses / Role',
                'icon'        => 'fas fa-user-gear',
                'category'    => 'Sistem Super Admin',
                'description' => 'Atur wewenang dan batasan menu untuk setiap role pengguna',
            ],
            'portal_warga' => [
                'name'        => 'Portal Mandiri Warga',
                'icon'        => 'fas fa-id-card',
                'category'    => 'Portal Warga',
                'description' => 'Akses layanan mandiri warga (Tagihan, KTW Digital, Profil)',
            ],
            'profil' => [
                'name'        => 'Profil Saya',
                'icon'        => 'fas fa-id-badge',
                'category'    => 'Akun',
                'description' => 'Halaman informasi profil pribadi dan ubah password akun',
            ],
        ];
    }

    /**
     * Cek apakah role tertentu memiliki izin mengakses menu key tertentu
     */
    public static function canRoleAccess(?string $role, string $menuKey): bool
    {
        if (empty($role)) {
            return false;
        }

        // Super Admin selalu memiliki akses ke seluruh menu
        if ($role === 'Admin' || $role === 'Super Admin') {
            return true;
        }

        // Hak akses role diambil dari database dengan caching
        $allPermissions = Cache::remember('role_permissions_matrix', 3600, function () {
            $map = [];
            try {
                $records = self::all();
                foreach ($records as $item) {
                    $p = $item->permissions;
                    if (is_string($p)) {
                        $p = json_decode($p, true) ?: [];
                    }
                    $map[$item->role] = is_array($p) ? $p : [];
                }
            } catch (\Throwable $e) {
                // Fallback jika tabel belum siap
            }
            return $map;
        });

        if (is_array($allPermissions) && array_key_exists($role, $allPermissions)) {
            return in_array($menuKey, $allPermissions[$role], true);
        }

        // Fallback bawaan jika belum ada di database
        return self::getDefaultFallbackPermission($role, $menuKey);
    }

    /**
     * Fallback izin default jika database belum dikonfigurasi
     */
    protected static function getDefaultFallbackPermission(string $role, string $menuKey): bool
    {
        switch ($role) {
            case 'Ketua RT':
                return in_array($menuKey, ['dashboard', 'warga', 'houses', 'pengurus', 'bagan_pengurus', 'iuran', 'tagihan_saya', 'riwayat_kas', 'pengumuman', 'surat', 'pesan', 'notifikasi', 'log_keamanan', 'profil']);
            case 'Sekretaris':
                return in_array($menuKey, ['dashboard', 'warga', 'houses', 'pengurus', 'bagan_pengurus', 'tagihan_saya', 'pengumuman', 'surat', 'pesan', 'notifikasi', 'profil']);
            case 'Bendahara':
                return in_array($menuKey, ['dashboard', 'houses', 'iuran', 'tagihan_saya', 'riwayat_kas', 'pengumuman', 'pesan', 'notifikasi', 'bagan_pengurus', 'profil']);
            case 'Seksi Keamanan':
                return in_array($menuKey, ['dashboard', 'warga', 'houses', 'tagihan_saya', 'pengumuman', 'pesan', 'notifikasi', 'log_keamanan', 'bagan_pengurus', 'profil']);
            case 'Pengurus':
                return in_array($menuKey, ['dashboard', 'warga', 'houses', 'pengurus', 'bagan_pengurus', 'iuran', 'tagihan_saya', 'riwayat_kas', 'pengumuman', 'surat', 'pesan', 'notifikasi', 'pengaturan', 'profil']);
            case 'Warga':
                return in_array($menuKey, ['portal_warga', 'tagihan_saya', 'pengumuman', 'surat', 'pesan', 'notifikasi', 'bagan_pengurus', 'profil']);
            default:
                return in_array($menuKey, ['profil', 'tagihan_saya']);
        }
    }

    /**
     * Dapatkan daftar status maintenance untuk seluruh menu sistem
     */
    public static function getMaintenanceStatus(): array
    {
        return Cache::rememberForever('system_menu_maintenance', function () {
            $path = storage_path('app/menu_maintenance.json');
            if (file_exists($path)) {
                $data = json_decode(file_get_contents($path), true);
                if (is_array($data)) return $data;
            }
            return [];
        });
    }

    /**
     * Periksa apakah menu tertentu sedang dalam mode maintenance
     */
    public static function isMenuInMaintenance(string $menuKey): bool
    {
        $status = self::getMaintenanceStatus();
        return !empty($status[$menuKey]);
    }

    /**
     * Ubah status maintenance menu sistem (On / Off)
     */
    public static function toggleMenuMaintenance(string $menuKey, ?bool $state = null): bool
    {
        $status = self::getMaintenanceStatus();
        if ($state !== null) {
            $status[$menuKey] = (bool) $state;
        } else {
            $status[$menuKey] = empty($status[$menuKey]);
        }
        
        $path = storage_path('app');
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
        file_put_contents(storage_path('app/menu_maintenance.json'), json_encode($status, JSON_PRETTY_PRINT));
        
        Cache::forget('system_menu_maintenance');
        Cache::forever('system_menu_maintenance', $status);
        
        return (bool) $status[$menuKey];
    }

    /**
     * Bersihkan cache matriks permissions secara manual
     */
    public static function clearCache(): void
    {
        Cache::forget('role_permissions_matrix');
        Cache::forget('system_menu_maintenance');
    }

    /**
     * Bersihkan cache matriks permissions saat ada perubahan
     */
    protected static function booted()
    {
        static::saved(function () {
            self::clearCache();
        });

        static::deleted(function () {
            self::clearCache();
        });
    }
}
