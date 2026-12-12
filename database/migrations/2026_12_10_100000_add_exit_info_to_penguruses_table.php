<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Tambah kolom info pemberhentian pengurus (OFF / Demisioner).
     */
    public function up(): void
    {
        if (!Schema::hasTable('penguruses')) {
            return;
        }

        Schema::table('penguruses', function (Blueprint $table) {
            if (!Schema::hasColumn('penguruses', 'exit_date')) {
                $table->date('exit_date')->nullable()->after('status')->comment('Tanggal berhenti / purna tugas');
            }
            if (!Schema::hasColumn('penguruses', 'exit_note')) {
                $table->string('exit_note', 255)->nullable()->after('exit_date')->comment('Keterangan alasan berhenti');
            }
        });
    }

    public function down(): void
    {
        if (!Schema::hasTable('penguruses')) {
            return;
        }

        Schema::table('penguruses', function (Blueprint $table) {
            if (Schema::hasColumn('penguruses', 'exit_note')) {
                $table->dropColumn('exit_note');
            }
            if (Schema::hasColumn('penguruses', 'exit_date')) {
                $table->dropColumn('exit_date');
            }
        });
    }
};
