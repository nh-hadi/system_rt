<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tabel master rumah (unit) sebagai sumber data utama alamat & akun login hunian.
     */
    public function up(): void
    {
        if (Schema::hasTable('houses')) {
            return;
        }

        Schema::create('houses', function (Blueprint $table) {
            $table->id();

            $table->string('rw', 20)->default('09')->comment('Wilayah RW induk, mis. 09');
            $table->string('rt', 20)->nullable()->comment('Wilayah RT unit, mis. 02');
            $table->string('blok', 50)->comment('Kode blok murni, mis. E4');
            $table->string('no_rumah', 50)->comment('Nomor fisik rumah, mis. 01');

            $table->string('username', 100)->unique()->comment('Username login hunian, mis. E4/01');
            $table->string('password')->comment('Password login hunian (hashed)');
            $table->boolean('password_changed')->default(false)->comment('False = masih memakai password default');

            $table->foreignId('owner_id')->nullable()->constrained('wargas')->nullOnDelete()
                ->comment('Pemilik unit (warga)');

            $table->enum('occupancy_type', ['MILIK_SENDIRI', 'DISEWAKAN'])->default('MILIK_SENDIRI')
                ->comment('Status kepemilikan unit');
            $table->enum('rental_status', ['TERISI', 'KOSONG'])->default('KOSONG')
                ->comment('Status hunian untuk unit yang disewakan');
            $table->enum('residency_category', ['REGULER', 'NON_REGULER'])->default('REGULER')
                ->comment('Kategori tarif penghuni');

            $table->boolean('is_primary_home')->default(false)->comment('Rumah utama pemilik (akun monitoring)');
            $table->boolean('is_login_enabled')->default(false)->comment('Akun login hunian aktif');
            $table->date('occupied_since')->nullable()->comment('Tanggal mulai dihuni');

            $table->timestamps();

            $table->unique(['blok', 'no_rumah']);
            $table->index(['rt', 'rental_status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('houses');
    }
};
