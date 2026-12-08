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
        // 1. Tambah kolom blok dan nomor_rumah ke tabel users jika belum ada
        Schema::table('users', function (Blueprint $table) {
            if (!Schema::hasColumn('users', 'blok')) {
                $table->string('blok', 50)->nullable();
            }
            if (!Schema::hasColumn('users', 'nomor_rumah')) {
                $table->string('nomor_rumah', 50)->nullable();
            }
        });

        // 2. Normalisasi data users: blok, nomor_rumah (hanya angka/kode), rt (angka murni), rw (angka murni)
        $users = DB::table('users')->get();
        foreach ($users as $u) {
            $houseNumber = $u->house_number ?? '';
            $parsed = $this->parseHouseAndBlock($houseNumber);
            
            $blok = ($u->blok ?? null) ?: $parsed['blok'];
            $noRumah = $parsed['nomor_rumah'] ?: ($u->nomor_rumah ?? null);
            if ($noRumah) {
                $noRumah = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($noRumah));
                if (empty($noRumah) || strtolower($noRumah) === 'no' || strtolower($noRumah) === 'no.') {
                    $noRumah = null;
                }
            }

            $updateData = [
                'blok' => $blok,
                'nomor_rumah' => $noRumah,
            ];

            // Normalisasi RT menjadi angka murni (misal: 02, 05) jika ada kolom rt
            if (isset($u->rt) && !empty($u->rt)) {
                $rtDigits = preg_replace('/\D/', '', $u->rt);
                $updateData['rt'] = !empty($rtDigits) ? str_pad($rtDigits, 2, '0', STR_PAD_LEFT) : null;
            }

            // Normalisasi RW menjadi angka murni (misal: 09) jika ada kolom rw
            if (isset($u->rw) && !empty($u->rw)) {
                $rwDigits = preg_replace('/\D/', '', $u->rw);
                $updateData['rw'] = !empty($rwDigits) ? str_pad($rwDigits, 2, '0', STR_PAD_LEFT) : null;
            }

            DB::table('users')->where('id', $u->id)->update($updateData);
        }

        // 3. Normalisasi juga di tabel wargas agar selaras (angka murni untuk rt, rw, no rumah)
        if (Schema::hasTable('wargas')) {
            $wargas = DB::table('wargas')->get();
            foreach ($wargas as $w) {
                $blok = $w->blok;
                $noRumah = $w->nomor_rumah;

                if ($blok && (strtolower($blok) === 'no' || strtolower($blok) === 'nomor')) {
                    $blok = null;
                }
                if ($blok) {
                    $blok = preg_replace('/^Blok\s+/i', '', trim($blok));
                }

                if ($noRumah) {
                    $noRumah = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($noRumah));
                    if (empty($noRumah) || strtolower($noRumah) === 'no' || strtolower($noRumah) === 'no.') {
                        $noRumah = null;
                    }
                }

                $rt = $w->rt;
                if (!empty($rt)) {
                    $rtDigits = preg_replace('/\D/', '', $rt);
                    $rt = !empty($rtDigits) ? str_pad($rtDigits, 2, '0', STR_PAD_LEFT) : null;
                }

                $rw = $w->rw;
                if (!empty($rw)) {
                    $rwDigits = preg_replace('/\D/', '', $rw);
                    $rw = !empty($rwDigits) ? str_pad($rwDigits, 2, '0', STR_PAD_LEFT) : null;
                }

                DB::table('wargas')->where('id', $w->id)->update([
                    'blok' => $blok,
                    'nomor_rumah' => $noRumah,
                    'rt' => $rt,
                    'rw' => $rw,
                ]);
            }
        }

        // 4. Normalisasi di tabel kartu_keluargas
        if (Schema::hasTable('kartu_keluargas')) {
            $kks = DB::table('kartu_keluargas')->get();
            foreach ($kks as $kk) {
                $blok = $kk->blok;
                $noRumah = $kk->nomor_rumah;

                if ($blok && (strtolower($blok) === 'no' || strtolower($blok) === 'nomor')) {
                    $blok = null;
                }
                if ($blok) {
                    $blok = preg_replace('/^Blok\s+/i', '', trim($blok));
                }

                if ($noRumah) {
                    $noRumah = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($noRumah));
                    if (empty($noRumah) || strtolower($noRumah) === 'no' || strtolower($noRumah) === 'no.') {
                        $noRumah = null;
                    }
                }

                $rt = $kk->rt;
                if (!empty($rt)) {
                    $rtDigits = preg_replace('/\D/', '', $rt);
                    $rt = !empty($rtDigits) ? str_pad($rtDigits, 2, '0', STR_PAD_LEFT) : null;
                }

                $rw = $kk->rw;
                if (!empty($rw)) {
                    $rwDigits = preg_replace('/\D/', '', $rw);
                    $rw = !empty($rwDigits) ? str_pad($rwDigits, 2, '0', STR_PAD_LEFT) : null;
                }

                DB::table('kartu_keluargas')->where('id', $kk->id)->update([
                    'blok' => $blok,
                    'nomor_rumah' => $noRumah,
                    'rt' => $rt,
                    'rw' => $rw,
                ]);
            }
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            if (Schema::hasColumn('users', 'nomor_rumah')) {
                $table->dropColumn('nomor_rumah');
            }
            if (Schema::hasColumn('users', 'blok')) {
                $table->dropColumn('blok');
            }
        });
    }

    /**
     * Helper parsing string house_number
     */
    private function parseHouseAndBlock(string $str): array
    {
        if (empty(trim($str))) {
            return ['blok' => null, 'nomor_rumah' => null];
        }
        $str = trim($str);

        // Pattern: No. 01 / No 20
        if (preg_match('/^(?:no\.?|nomor)\s*([0-9A-Za-z\.\/\-]+)$/i', $str, $m)) {
            return ['blok' => null, 'nomor_rumah' => trim($m[1])];
        }

        // Pattern: Blok XX No. YY atau E14 No. 10
        if (preg_match('/^(?:blok\s+)?([A-Za-z0-9\/\-]+)\s*(?:,\s*)?(?:no\.?|nomor|\s)\s*([0-9A-Za-z\.\/\-]+)?$/i', $str, $m)) {
            $b = preg_replace('/^blok\s+/i', '', trim($m[1]));
            if (strcasecmp($b, 'no') === 0 || strcasecmp($b, 'nomor') === 0) {
                $b = null;
            }
            $no = isset($m[2]) ? preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($m[2])) : null;
            return ['blok' => $b, 'nomor_rumah' => $no];
        }

        // Pattern angka murni
        if (preg_match('/^[0-9]+$/', $str)) {
            return ['blok' => null, 'nomor_rumah' => $str];
        }

        return ['blok' => preg_replace('/^blok\s+/i', '', $str), 'nomor_rumah' => null];
    }
};
