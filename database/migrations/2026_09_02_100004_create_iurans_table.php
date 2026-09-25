<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi tabel iurans.
     */
    public function up(): void
    {
        Schema::create('iurans', function (Blueprint $table) {
            $table->id();
            
            // Nama Program Iuran (contoh: Iuran Kebersihan, Keamanan, Kas RT)
            $table->string('title')->comment('Nama program iuran');
            
            // Tipe / Frekuensi Iuran
            $table->enum('type', ['Bulanan', 'Mingguan', 'Harian', 'Insidental'])->default('Bulanan')->comment('Frekuensi iuran');
            
            // Tarif / Nominal Iuran per KK
            $table->decimal('amount', 12, 2)->default(0)->comment('Nominal tarif per KK');
            
            // Deskripsi / Peruntukan Dana
            $table->text('description')->nullable()->comment('Keterangan peruntukan iuran');
            
            // Status Program Iuran
            $table->enum('status', ['Aktif', 'Nonaktif'])->default('Aktif')->comment('Status program iuran');
            
            $table->timestamps();
        });
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        Schema::dropIfExists('iurans');
    }
};
