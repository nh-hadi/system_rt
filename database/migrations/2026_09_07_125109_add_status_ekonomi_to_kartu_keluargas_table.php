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
        if (Schema::hasTable('kartu_keluargas') && !Schema::hasColumn('kartu_keluargas', 'status_ekonomi')) {
            Schema::table('kartu_keluargas', function (Blueprint $table) {
                $table->enum('status_ekonomi', ['Mampu', 'Kurang Mampu'])->default('Mampu')->after('residence_status')->comment('Kategori ekonomi: Mampu / Kurang Mampu');
            });
        }
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('kartu_keluargas', function (Blueprint $table) {
            $table->dropColumn('status_ekonomi');
        });
    }
};
