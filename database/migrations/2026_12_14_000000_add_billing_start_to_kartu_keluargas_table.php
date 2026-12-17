<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambahkan acuan mulai kewajiban iuran per Kartu Keluarga.
     * Dipakai agar warga yang baru menetap tidak dianggap menunggak
     * sebelum bulan ia mulai menempati rumah.
     */
    public function up(): void
    {
        Schema::table('kartu_keluargas', function (Blueprint $table) {
            $table->date('billing_start_date')
                ->nullable()
                ->after('residence_status')
                ->comment('Awal bulan kewajiban iuran berlaku (nullable = ikut periode program)');
        });
    }

    public function down(): void
    {
        Schema::table('kartu_keluargas', function (Blueprint $table) {
            $table->dropColumn('billing_start_date');
        });
    }
};
