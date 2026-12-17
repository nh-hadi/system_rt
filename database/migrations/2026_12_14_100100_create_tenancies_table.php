<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Riwayat huni (tenancy) per rumah: siapa menempati, sejak kapan, sampai kapan.
     */
    public function up(): void
    {
        if (Schema::hasTable('tenancies')) {
            return;
        }

        Schema::create('tenancies', function (Blueprint $table) {
            $table->id();

            $table->foreignId('house_id')->constrained('houses')->cascadeOnDelete();
            $table->foreignId('resident_id')->constrained('wargas')->cascadeOnDelete();

            $table->date('start_date')->comment('Tanggal mulai menetap');
            $table->date('end_date')->nullable()->comment('Tanggal akhir menetap (null = masih aktif)');
            $table->enum('status', ['AKTIF', 'SELESAI'])->default('AKTIF');

            $table->timestamps();

            $table->index(['house_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('tenancies');
    }
};
