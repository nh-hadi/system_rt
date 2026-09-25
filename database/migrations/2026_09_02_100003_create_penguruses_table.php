<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel penguruses.
     */
    public function up(): void
    {
        Schema::create('penguruses', function (Blueprint $table) {
            $table->id();
            
            // Relasi ke Data Warga
            $table->foreignId('warga_id')->constrained('wargas')->onDelete('cascade')->comment('FK ke tabel wargas');
            
            // Jabatan Pengurus RT (Ketua RT, Sekretaris, Bendahara, Keamanan, Humas, dll)
            $table->string('position', 100)->comment('Jabatan struktur RT');
            
            // Periode Masa Bakti (Tahun)
            $table->year('period_start')->comment('Tahun awal jabatan');
            $table->year('period_end')->comment('Tahun akhir jabatan');
            
            // Nomor SK Pengurus RT
            $table->string('sk_number', 100)->nullable()->comment('Nomor SK penetapan pengurus');
            
            // Status Keaktifan
            $table->enum('status', ['Aktif', 'Demisioner'])->default('Aktif')->comment('Status keaktifan pengurus');
            
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('penguruses');
    }
};
