<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Ubah kategori warga dari "Mampu / Kurang Mampu" menjadi "Regular / Non Reguler".
     * Kolom enum diperluas dulu agar data lama bisa dipetakan tanpa kehilangan riwayat,
     * lalu dipersempit ke dua nilai final.
     */
    public function up(): void
    {
        DB::statement("ALTER TABLE `kartu_keluargas` MODIFY `status_ekonomi` ENUM('Mampu','Kurang Mampu','Regular','Non Reguler') NOT NULL DEFAULT 'Regular' COMMENT 'Kategori warga'");

        DB::table('kartu_keluargas')
            ->whereIn('status_ekonomi', ['Mampu', 'mampu'])
            ->update(['status_ekonomi' => 'Regular']);

        DB::table('kartu_keluargas')
            ->where('status_ekonomi', 'Kurang Mampu')
            ->update(['status_ekonomi' => 'Non Reguler']);

        DB::statement("ALTER TABLE `kartu_keluargas` MODIFY `status_ekonomi` ENUM('Regular','Non Reguler') NOT NULL DEFAULT 'Regular' COMMENT 'Kategori warga: Regular / Non Reguler'");
    }

    public function down(): void
    {
        DB::statement("ALTER TABLE `kartu_keluargas` MODIFY `status_ekonomi` ENUM('Regular','Non Reguler','Mampu','Kurang Mampu') NOT NULL DEFAULT 'Mampu' COMMENT 'Kategori warga'");

        DB::table('kartu_keluargas')
            ->where('status_ekonomi', 'Regular')
            ->update(['status_ekonomi' => 'Mampu']);

        DB::table('kartu_keluargas')
            ->where('status_ekonomi', 'Non Reguler')
            ->update(['status_ekonomi' => 'Kurang Mampu']);

        DB::statement("ALTER TABLE `kartu_keluargas` MODIFY `status_ekonomi` ENUM('Mampu','Kurang Mampu') NOT NULL DEFAULT 'Mampu' COMMENT 'Kategori ekonomi: Mampu / Kurang Mampu'");
    }
};
