<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        if (!Schema::hasTable('wilayah_rts')) {
            Schema::create('wilayah_rts', function (Blueprint $table) {
                $table->id();
                $table->string('nomor_rt', 30)->comment('Contoh: RT 01, RT 02');
                $table->string('nomor_rw', 30)->default('RW 09')->comment('Contoh: RW 09');
                $table->string('nama_ketua_rt', 100)->nullable()->comment('Nama Ketua RT yang menjabat');
                $table->string('phone_ketua', 30)->nullable()->comment('Nomor kontak Ketua RT');
                $table->string('keterangan', 255)->nullable()->comment('Cakupan wilayah atau blok rumah');
                $table->boolean('is_active')->default(true)->comment('Status aktif');
                $table->integer('order_num')->default(0);
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wilayah_rts');
    }
};
