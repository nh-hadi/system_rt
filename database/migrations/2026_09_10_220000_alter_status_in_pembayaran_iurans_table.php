<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Jalankan migrasi: Ubah kolom status di pembayaran_iurans agar mendukung status 'Ditolak'.
     */
    public function up(): void
    {
        try {
            DB::statement("ALTER TABLE `pembayaran_iurans` MODIFY COLUMN `status` VARCHAR(50) NOT NULL DEFAULT 'Lunas'");
        } catch (\Throwable $e) {
            Schema::table('pembayaran_iurans', function (Blueprint $table) {
                $table->string('status', 50)->default('Lunas')->change();
            });
        }
    }

    /**
     * Kembalikan migrasi.
     */
    public function down(): void
    {
        try {
            DB::statement("ALTER TABLE `pembayaran_iurans` MODIFY COLUMN `status` ENUM('Lunas', 'Pending', 'Belum Lunas') NOT NULL DEFAULT 'Lunas'");
        } catch (\Throwable $e) {}
    }
};
