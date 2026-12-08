<?php

namespace Database\Seeders;

use App\Models\KartuKeluarga;
use App\Models\Pengurus;
use App\Models\User;
use App\Models\Warga;
use Faker\Factory as Faker;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class AkunRtSeeder extends Seeder
{
    public function run(): void
    {
        $faker = Faker::create('id_ID');
        $password = Hash::make('12345678');

        $accounts = [
            ['email' => 'ketuart@gmail.com', 'role' => 'Ketua RT', 'rt' => '02', 'blok' => 'E4'],
            ['email' => 'bendahara@gmail.com', 'role' => 'Bendahara', 'rt' => '02', 'blok' => 'E5'],
            ['email' => 'sekretaris@gmail.com', 'role' => 'Sekretaris', 'rt' => '02', 'blok' => 'E6'],
        ];

        $wargaMapping = [
            '02' => ['E4', 'E5', 'E6', 'E7', 'E8', 'E9'],
            '04' => ['E10', 'E11', 'E12', 'E13'],
            '05' => ['E1a', 'E1b', 'E2a', 'E2b', 'E3b', 'E14'],
        ];

        foreach ($wargaMapping as $rtNum => $bloks) {
            foreach ($bloks as $blok) {
                $accounts[] = [
                    'email' => 'wargart' . $rtNum . strtolower($blok) . '@gmail.com',
                    'role' => 'Warga',
                    'rt' => $rtNum,
                    'blok' => $blok,
                ];
            }
        }

        foreach ($accounts as $acc) {
            $name = $faker->name();
            $nik = $faker->unique()->numerify('3201############');
            $phone = $faker->numerify('+628##########');

            $kk = KartuKeluarga::create([
                'house_number' => $acc['blok'],
                'rt_rw' => 'RT ' . $acc['rt'] . ' / RW 09',
                'rt' => $acc['rt'],
                'rw' => '09',
                'blok' => $acc['blok'],
                'address' => 'Cluster Orchid ' . ($acc['blok'] ?? 'RT ' . $acc['rt']),
            ]);

            $warga = Warga::create([
                'kartu_keluarga_id' => $kk->id,
                'nik' => $nik,
                'name' => $name,
                'gender' => $faker->randomElement(['L', 'P']),
                'phone' => $phone,
                'relation' => 'Kepala Keluarga',
                'is_head_of_family' => true,
                'rt' => $acc['rt'],
                'rw' => '09',
                'blok' => $acc['blok'],
            ]);

            User::updateOrCreate(
                ['email' => $acc['email']],
                [
                    'name' => $name,
                    'nik' => $nik,
                    'phone' => $phone,
                    'role' => $acc['role'],
                    'status' => 'Aktif',
                    'rt' => $acc['rt'],
                    'rw' => '09',
                    'blok' => $acc['blok'],
                    'warga_id' => $warga->id,
                    'email_verified_at' => now(),
                    'password' => $password,
                ]
            );

            if ($acc['role'] !== 'Warga') {
                Pengurus::updateOrCreate(
                    ['warga_id' => $warga->id],
                    [
                        'position' => $acc['role'],
                        'rt' => $acc['rt'],
                        'period_start' => '2026',
                        'period_end' => '2029',
                        'sk_number' => 'SK-RT/2026/01',
                        'status' => 'Aktif',
                    ]
                );
            }
        }
    }
}
