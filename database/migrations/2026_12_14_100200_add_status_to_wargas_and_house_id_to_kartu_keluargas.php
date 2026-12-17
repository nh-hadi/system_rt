<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Status keaktifan warga + acuan rumah utama pada Kartu Keluarga.
     */
    public function up(): void
    {
        if (Schema::hasTable('wargas') && !Schema::hasColumn('wargas', 'status')) {
            Schema::table('wargas', function (Blueprint $table) {
                $table->enum('status', ['AKTIF', 'NON-AKTIF'])->default('AKTIF')
                    ->after('is_head_of_family')
                    ->comment('Status huni warga; NON-AKTIF untuk warga yang sudah pindah');
            });
        }

        if (Schema::hasTable('kartu_keluargas') && !Schema::hasColumn('kartu_keluargas', 'house_id')) {
            Schema::table('kartu_keluargas', function (Blueprint $table) {
                $table->foreignId('house_id')->nullable()->after('billing_start_date')
                    ->constrained('houses')->nullOnDelete()
                    ->comment('Rumah utama KK yang dipilih dari Master Rumah');
            });

            // Backfill: cocokkan KK lama ke rumah berdasarkan pasangan blok + nomor rumah.
            $houses = DB::table('houses')->select('id', 'blok', 'no_rumah', 'rt', 'rw')->get();

            foreach (DB::table('kartu_keluargas')->whereNull('house_id')->get() as $kk) {
                $matched = $houses->first(function ($house) use ($kk) {
                    return $this->normalizeBlok($house->blok) === $this->normalizeBlok($kk->blok)
                        && $this->normalizeNomor($house->no_rumah) === $this->normalizeNomor($kk->nomor_rumah);
                });

                if (!$matched) {
                    continue;
                }

                DB::table('kartu_keluargas')->where('id', $kk->id)->update([
                    'house_id' => $matched->id,
                    'blok' => $matched->blok,
                    'nomor_rumah' => $matched->no_rumah,
                    'rt' => $matched->rt,
                    'rw' => $matched->rw,
                    'updated_at' => now(),
                ]);
            }
        }
    }

    public function down(): void
    {
        if (Schema::hasTable('kartu_keluargas') && Schema::hasColumn('kartu_keluargas', 'house_id')) {
            Schema::table('kartu_keluargas', function (Blueprint $table) {
                $table->dropConstrainedForeignId('house_id');
            });
        }

        if (Schema::hasTable('wargas') && Schema::hasColumn('wargas', 'status')) {
            Schema::table('wargas', function (Blueprint $table) {
                $table->dropColumn('status');
            });
        }
    }

    private function normalizeBlok(?string $value): string
    {
        return strtoupper(trim((string) preg_replace('/^Blok\s+/i', '', (string) $value)));
    }

    private function normalizeNomor(?string $value): string
    {
        return strtoupper(trim((string) preg_replace('/^(?:no\.?|nomor)\s*/i', '', (string) $value)));
    }
};
