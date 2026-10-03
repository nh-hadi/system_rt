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
        if (Schema::hasTable('wargas')) {
            Schema::table('wargas', function (Blueprint $table) {
                if (!Schema::hasColumn('wargas', 'blok')) {
                    $table->string('blok', 50)->nullable()->after('phone')->comment('Blok rumah (e.g. E4, E10, E1a)');
                }
                if (!Schema::hasColumn('wargas', 'nomor_rumah')) {
                    $table->string('nomor_rumah', 50)->nullable()->after('blok')->comment('Nomor fisik rumah (e.g. No. 01)');
                }
                if (!Schema::hasColumn('wargas', 'rt')) {
                    $table->string('rt', 20)->nullable()->after('nomor_rumah')->comment('Wilayah RT (e.g. RT 02)');
                }
                if (!Schema::hasColumn('wargas', 'rw')) {
                    $table->string('rw', 20)->default('RW 09')->after('rt')->comment('Wilayah RW (e.g. RW 09)');
                }
            });

            // Salin data domisili dari kartu_keluargas ke masing-masing warga
            $wargas = DB::table('wargas')
                ->join('kartu_keluargas', 'wargas.kartu_keluarga_id', '=', 'kartu_keluargas.id')
                ->select(
                    'wargas.id',
                    'kartu_keluargas.blok',
                    'kartu_keluargas.nomor_rumah',
                    'kartu_keluargas.rt',
                    'kartu_keluargas.rw',
                    'kartu_keluargas.house_number',
                    'kartu_keluargas.rt_rw'
                )
                ->get();

            foreach ($wargas as $w) {
                $blok = $w->blok;
                $noRumah = $w->nomor_rumah;
                $rt = $w->rt;
                $rw = $w->rw ?: 'RW 09';

                if (empty($blok) && !empty($w->house_number)) {
                    if (preg_match('/(?:Blok\s+)?([A-Za-z0-9]+)\s*(?:No\.?|Nomor)?\s*([0-9A-Za-z\.\/\-]+)?/i', $w->house_number, $m)) {
                        $blok = preg_replace('/^Blok\s+/i', '', trim($m[1] ?? ''));
                        if (!empty($m[2])) {
                            $noRumah = 'No. ' . ltrim(trim($m[2]), 'No. no. ');
                        }
                    }
                }

                if (empty($rt) && !empty($w->rt_rw)) {
                    if (preg_match('/(?:RT\.?\s*0*(\d+))/i', $w->rt_rw, $mRt)) {
                        $rt = 'RT ' . str_pad($mRt[1], 2, '0', STR_PAD_LEFT);
                    }
                    if (preg_match('/(?:RW\.?\s*0*(\d+))/i', $w->rt_rw, $mRw)) {
                        $rw = 'RW ' . str_pad($mRw[1], 2, '0', STR_PAD_LEFT);
                    }
                }

                DB::table('wargas')->where('id', $w->id)->update([
                    'blok' => $blok ? preg_replace('/^Blok\s+/i', '', trim($blok)) : null,
                    'nomor_rumah' => $noRumah,
                    'rt' => $rt,
                    'rw' => $rw,
                    'updated_at' => now(),
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (Schema::hasTable('wargas')) {
            Schema::table('wargas', function (Blueprint $table) {
                $table->dropColumn(['blok', 'nomor_rumah', 'rt', 'rw']);
            });
        }
    }
};
