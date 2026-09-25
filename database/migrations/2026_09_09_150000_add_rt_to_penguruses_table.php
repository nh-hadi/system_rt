<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Jalankan migrasi penambahan kolom RT di tabel penguruses.
     */
    public function up(): void
    {
        if (Schema::hasTable('penguruses') && !Schema::hasColumn('penguruses', 'rt')) {
            Schema::table('penguruses', function (Blueprint $table) {
                $table->string('rt', 50)->default('RT 02')->nullable()->after('position')->comment('Wilayah unit RT pengurus bertugas');
            });
        }
    }

    /**
     * Batalkan migrasi.
     */
    public function down(): void
    {
        if (Schema::hasTable('penguruses') && Schema::hasColumn('penguruses', 'rt')) {
            Schema::table('penguruses', function (Blueprint $table) {
                $table->dropColumn('rt');
            });
        }
    }
};
