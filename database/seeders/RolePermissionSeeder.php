<?php

namespace Database\Seeders;

use App\Models\RolePermission;
use Illuminate\Database\Seeder;

class RolePermissionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $defaultRoles = [
            [
                'role'         => 'Admin',
                'display_name' => 'Super Administrator',
                'description'  => 'Pemilik sistem dengan akses penuh tanpa batas ke semua fitur & hak akses.',
                'permissions'  => array_keys(RolePermission::getSystemMenus()),
                'is_system'    => true,
            ],
            [
                'role'         => 'Ketua RT',
                'display_name' => 'Ketua RT',
                'description'  => 'Pimpinan RT dengan kewenangan data warga, surat, iuran, & pengumuman.',
                'permissions'  => ['dashboard', 'warga', 'houses', 'pengurus', 'iuran', 'riwayat_kas', 'pengumuman', 'surat', 'pesan', 'notifikasi', 'log_keamanan', 'portal_warga'],
                'is_system'    => true,
            ],
            [
                'role'         => 'Sekretaris',
                'display_name' => 'Sekretaris RT',
                'description'  => 'Bertanggung jawab atas administrasi warga, pengumuman, & persetujuan surat.',
                'permissions'  => ['dashboard', 'warga', 'houses', 'pengurus', 'pengumuman', 'surat', 'pesan', 'notifikasi', 'portal_warga'],
                'is_system'    => true,
            ],
            [
                'role'         => 'Bendahara',
                'display_name' => 'Bendahara RT',
                'description'  => 'Bertanggung jawab atas kas, verifikasi iuran warga, & cetak laporan keuangan.',
                'permissions'  => ['dashboard', 'houses', 'iuran', 'riwayat_kas', 'pengumuman', 'pesan', 'notifikasi', 'portal_warga'],
                'is_system'    => true,
            ],
            [
                'role'         => 'Seksi Keamanan',
                'display_name' => 'Seksi Keamanan / Kamtibmas',
                'description'  => 'Petugas keamanan lingkungan untuk pantauan warga, log keamanan, & aduan.',
                'permissions'  => ['dashboard', 'warga', 'houses', 'pengumuman', 'pesan', 'notifikasi', 'log_keamanan', 'portal_warga'],
                'is_system'    => false,
            ],
            [
                'role'         => 'Pengurus',
                'display_name' => 'Pengurus Umum',
                'description'  => 'Anggota kepengurusan RT umum dengan akses operasional standar.',
                'permissions'  => ['dashboard', 'warga', 'houses', 'pengurus', 'iuran', 'riwayat_kas', 'pengumuman', 'surat', 'pesan', 'notifikasi', 'pengaturan', 'portal_warga'],
                'is_system'    => true,
            ],
            [
                'role'         => 'Warga',
                'display_name' => 'Warga RT (Layanan Mandiri)',
                'description'  => 'Anggota warga dengan akses mandiri ke tagihan iuran, surat, dan KTW.',
                'permissions'  => ['portal_warga', 'pengumuman', 'surat', 'pesan', 'notifikasi'],
                'is_system'    => true,
            ],
        ];

        foreach ($defaultRoles as $data) {
            RolePermission::updateOrCreate(['role' => $data['role']], $data);
        }
    }
}
