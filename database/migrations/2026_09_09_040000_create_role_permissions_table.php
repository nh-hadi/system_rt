<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        // 1. Buat Tabel role_permissions untuk menyimpan matriks akses menu
        if (!Schema::hasTable('role_permissions')) {
            Schema::create('role_permissions', function (Blueprint $table) {
                $table->id();
                $table->string('role', 50)->unique();
                $table->string('display_name', 100);
                $table->string('description', 255)->nullable();
                $table->json('permissions')->nullable()->comment('Daftar menu key yang diizinkan');
                $table->boolean('is_system')->default(false)->comment('Role bawaan sistem');
                $table->timestamps();
            });
        }

        // 2. Modifikasi kolom role pada tabel users agar fleksibel (string 50)
        try {
            Schema::table('users', function (Blueprint $table) {
                $table->string('role', 50)->default('Warga')->change();
            });
        } catch (\Throwable $e) {
            // Fallback raw query jika change() butuh doctrine/dbal
            try {
                DB::statement("ALTER TABLE users MODIFY COLUMN role VARCHAR(50) NOT NULL DEFAULT 'Warga'");
            } catch (\Throwable $ex) {}
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('role_permissions');
    }
};
