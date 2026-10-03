<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Tambah kolom blok, nomor_rumah, rt, rw ke tabel kartu_keluargas
        if (Schema::hasTable('kartu_keluargas')) {
            Schema::table('kartu_keluargas', function (Blueprint $table) {
                if (!Schema::hasColumn('kartu_keluargas', 'blok')) {
                    $table->string('blok', 50)->nullable()->after('house_number')->comment('Nama Blok rumah, misal: E4, E10, E1a');
                }
                if (!Schema::hasColumn('kartu_keluargas', 'nomor_rumah')) {
                    $table->string('nomor_rumah', 50)->nullable()->after('blok')->comment('Nomor fisik rumah, misal: 01, 02');
                }
                if (!Schema::hasColumn('kartu_keluargas', 'rt')) {
                    $table->string('rt', 20)->nullable()->after('nomor_rumah')->comment('Wilayah RT, misal: RT 02');
                }
                if (!Schema::hasColumn('kartu_keluargas', 'rw')) {
                    $table->string('rw', 20)->default('RW 09')->after('rt')->comment('Wilayah RW induk, misal: RW 09');
                }
            });

            // Sinkronisasi data lama dari house_number dan rt_rw
            $allKk = DB::table('kartu_keluargas')->get();
            foreach ($allKk as $kk) {
                $updates = [];
                
                // Parse house_number (contoh: "Blok E4 No. 01" atau "E4 No. 01" atau "Blok B2 No. 08")
                if (!empty($kk->house_number) && empty($kk->blok)) {
                    if (preg_match('/(?:Blok\s+)?([A-Za-z0-9]+)\s*(?:No\.?|Nomor)?\s*([0-9A-Za-z\.\/\-]+)?/i', $kk->house_number, $matches)) {
                        $updates['blok'] = $matches[1] ?? null;
                        if (!empty($matches[2])) {
                            $updates['nomor_rumah'] = 'No. ' . ltrim(trim($matches[2]), 'No. no. ');
                        }
                    }
                }

                // Parse rt_rw (contoh: "RT 02 / RW 09")
                if (!empty($kk->rt_rw)) {
                    if (empty($kk->rt) && preg_match('/(?:RT\.?\s*0*(\d+))/i', $kk->rt_rw, $mRt)) {
                        $updates['rt'] = 'RT ' . str_pad($mRt[1], 2, '0', STR_PAD_LEFT);
                    }
                    if (empty($kk->rw) && preg_match('/(?:RW\.?\s*0*(\d+))/i', $kk->rt_rw, $mRw)) {
                        $updates['rw'] = 'RW ' . str_pad($mRw[1], 2, '0', STR_PAD_LEFT);
                    }
                }

                if (!empty($updates)) {
                    $updates['updated_at'] = now();
                    DB::table('kartu_keluargas')->where('id', $kk->id)->update($updates);
                }
            }
        }

        // 2. Pastikan tabel master_rts dan master_bloks ada
        if (!Schema::hasTable('master_rts')) {
            Schema::create('master_rts', function (Blueprint $table) {
                $table->id();
                $table->string('nama_rt', 50)->unique();
                $table->timestamps();
            });
        }

        if (!Schema::hasTable('master_bloks')) {
            Schema::create('master_bloks', function (Blueprint $table) {
                $table->id();
                $table->unsignedBigInteger('master_rt_id');
                $table->string('nama_blok', 50);
                $table->timestamps();
            });
        }

        // 3. Masukkan data RT & Blok lengkap sesuai contoh_laporan (Langsung kode blok murni: E1 s/d E14)
        $mapping = [
            'RT 02' => ['E4', 'E5', 'E6', 'E7', 'E8', 'E9'],
            'RT 04' => ['E10', 'E11', 'E12', 'E13'],
            'RT 05' => ['E1a', 'E1b', 'E2a', 'E2b', 'E3b', 'E14'],
        ];

        foreach ($mapping as $namaRt => $bloks) {
            $rt = DB::table('master_rts')->where('nama_rt', $namaRt)->first();
            if (!$rt) {
                $rtId = DB::table('master_rts')->insertGetId([
                    'nama_rt' => $namaRt,
                    'created_at' => now(),
                    'updated_at' => now(),
                ]);
            } else {
                $rtId = $rt->id;
            }

            foreach ($bloks as $blok) {
                $exists = DB::table('master_bloks')
                    ->where('master_rt_id', $rtId)
                    ->where('nama_blok', $blok)
                    ->exists();

                if (!$exists) {
                    DB::table('master_bloks')->insert([
                        'master_rt_id' => $rtId,
                        'nama_blok' => $blok,
                        'created_at' => now(),
                        'updated_at' => now(),
                    ]);
                }
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('kartu_keluargas')) {
            Schema::table('kartu_keluargas', function (Blueprint $table) {
                $table->dropColumn(['blok', 'nomor_rumah', 'rt', 'rw']);
            });
        }
    }
};
