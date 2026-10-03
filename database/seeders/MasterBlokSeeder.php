<?php

namespace Database\Seeders;

use App\Models\MasterRt;
use App\Models\MasterBlok;
use App\Models\MasterRw;
use Illuminate\Database\Seeder;

class MasterBlokSeeder extends Seeder
{
    /**
     * Seed master RT, RW, dan Blok rumah Cluster Orchid E.
     */
    public function run(): void
    {
        // 1. Inisialisasi RW 09
        MasterRw::firstOrCreate(['nama_rw' => 'RW 09']);

        // 2. Daftar RT dan Blok perumahan Cluster Orchid E (Langsung kode blok murni: E1 s/d E14)
        $mapping = [
            'RT 02' => ['E4', 'E5', 'E6', 'E7', 'E8', 'E9'],
            'RT 04' => ['E10', 'E11', 'E12', 'E13'],
            'RT 05' => ['E1a', 'E1b', 'E2a', 'E2b', 'E3b', 'E14'],
        ];

        // Bersihkan prefix 'Blok ' yang lama dari master_bloks
        foreach (MasterBlok::all() as $b) {
            $clean = preg_replace('/^Blok\s+/i', '', trim($b->nama_blok));
            if ($clean !== $b->nama_blok) {
                $dup = MasterBlok::where('master_rt_id', $b->master_rt_id)->where('nama_blok', $clean)->first();
                if ($dup && $dup->id !== $b->id) {
                    $b->delete();
                } else {
                    $b->update(['nama_blok' => $clean]);
                }
            }
        }

        foreach ($mapping as $namaRt => $bloks) {
            $rt = MasterRt::firstOrCreate(['nama_rt' => $namaRt]);

            foreach ($bloks as $blok) {
                MasterBlok::firstOrCreate([
                    'master_rt_id' => $rt->id,
                    'nama_blok' => $blok,
                ]);
            }
        }

        // 3. Bersihkan data dummy generic jika ada
        MasterBlok::whereIn('nama_blok', ['Orchid E1', 'Orchid E2', 'Orchid E3', 'Orchid E5', 'Blok Orchid E1', 'Blok Orchid E2', 'Blok Orchid E3', 'Blok Orchid E5'])->delete();
    }
}
