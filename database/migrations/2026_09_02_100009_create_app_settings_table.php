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
        if (!Schema::hasTable('app_settings')) {
            Schema::create('app_settings', function (Blueprint $table) {
                $table->id();
                $table->string('rt_number', 10)->default('02');
                $table->string('rw_number', 10)->default('09');
                $table->string('ketua_name', 100)->default('Bpk. H. Bambang Subagyo, S.E.');
                $table->string('phone', 30)->default('0812-3456-7890');
                $table->string('address', 255)->nullable()->default('Jl. Mawar Raya No. 02, RT 02 / RW 09');
                $table->string('kelurahan', 100)->default('Harapan Baru');
                $table->string('kecamatan', 100)->default('Setu');
                $table->string('kota_kabupaten', 100)->default('Kab. Bogor');
                $table->string('provinsi', 100)->default('Jawa Barat');
                $table->string('notes', 255)->nullable()->default('Sistem Informasi Manajemen RT Digital Terpadu');
                $table->timestamps();
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('app_settings');
    }
};
