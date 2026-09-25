<?php

namespace Database\Seeders;

use App\Models\User;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class SuperAdminSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        User::updateOrCreate(
            ['email' => 'nurhadiadmin@sistem-rt.id'],
            [
                'name'              => 'Super Administrator (Nurhadi)',
                'password'          => Hash::make('superadminrt23'),
                'role'              => 'Admin',
                'status'            => 'Aktif',
                'email_verified_at' => now(),
            ]
        );
    }
}
