<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        if (!Schema::hasColumn('houses', 'condition_status')) {
            Schema::table('houses', function (Blueprint $table) {
                $table->string('condition_status', 30)->default('LAYAK_HUNI')->after('rental_status');
            });
        }
    }

    public function down(): void
    {
        if (Schema::hasColumn('houses', 'condition_status')) {
            Schema::table('houses', function (Blueprint $table) {
                $table->dropColumn('condition_status');
            });
        }
    }
};
