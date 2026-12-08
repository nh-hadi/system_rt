<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // 1. Akun Super Admin Utama
        User::updateOrCreate(
            ['email' => 'nurhadiadmin@sistem-rt.id'],
            [
                'name'              => 'Super Administrator (Nurhadi)',
                'password'          => Hash::make('superadminrt23'),
                'role'              => 'Admin',
                'email_verified_at' => now(),
            ]
        );

        // 4. Inisialisasi Matriks Hak Akses & Role Bawaan
        $this->call(RolePermissionSeeder::class);

        // 5. Inisialisasi Master RT & Blok Cluster Orchid E
        $this->call(MasterBlokSeeder::class);
    }
}
