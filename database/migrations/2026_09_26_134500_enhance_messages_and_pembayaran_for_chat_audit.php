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
        // 1. Tambah kolom pendukung di tabel messages
        Schema::table('messages', function (Blueprint $table) {
            if (!Schema::hasColumn('messages', 'pembayaran_iuran_id')) {
                $table->foreignId('pembayaran_iuran_id')->nullable()->after('parent_id')->constrained('pembayaran_iurans')->nullOnDelete();
            }
            if (!Schema::hasColumn('messages', 'attachment')) {
                $table->string('attachment', 255)->nullable()->after('body');
            }
            if (!Schema::hasColumn('messages', 'message_type')) {
                $table->string('message_type', 50)->default('text')->after('attachment'); // text, iuran_submission, iuran_verification, iuran_rejection, akun_baru
            }
            if (!Schema::hasColumn('messages', 'meta_data')) {
                $table->json('meta_data')->nullable()->after('message_type');
            }
        });

        // 2. Tambah kolom audit di tabel pembayaran_iurans
        Schema::table('pembayaran_iurans', function (Blueprint $table) {
            if (!Schema::hasColumn('pembayaran_iurans', 'note')) {
                $table->text('note')->nullable()->after('proof_file');
            }
            if (!Schema::hasColumn('pembayaran_iurans', 'verified_by')) {
                $table->foreignId('verified_by')->nullable()->after('status')->constrained('users')->nullOnDelete();
            }
            if (!Schema::hasColumn('pembayaran_iurans', 'verified_at')) {
                $table->timestamp('verified_at')->nullable()->after('verified_by');
            }
            if (!Schema::hasColumn('pembayaran_iurans', 'rejection_reason')) {
                $table->text('rejection_reason')->nullable()->after('verified_at');
            }
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('messages', function (Blueprint $table) {
            if (Schema::hasColumn('messages', 'pembayaran_iuran_id')) {
                $table->dropForeign(['pembayaran_iuran_id']);
                $table->dropColumn('pembayaran_iuran_id');
            }
            if (Schema::hasColumn('messages', 'attachment')) {
                $table->dropColumn('attachment');
            }
            if (Schema::hasColumn('messages', 'message_type')) {
                $table->dropColumn('message_type');
            }
            if (Schema::hasColumn('messages', 'meta_data')) {
                $table->dropColumn('meta_data');
            }
        });

        Schema::table('pembayaran_iurans', function (Blueprint $table) {
            if (Schema::hasColumn('pembayaran_iurans', 'verified_by')) {
                $table->dropForeign(['verified_by']);
                $table->dropColumn('verified_by');
            }
            if (Schema::hasColumn('pembayaran_iurans', 'note')) {
                $table->dropColumn('note');
            }
            if (Schema::hasColumn('pembayaran_iurans', 'verified_at')) {
                $table->dropColumn('verified_at');
            }
            if (Schema::hasColumn('pembayaran_iurans', 'rejection_reason')) {
                $table->dropColumn('rejection_reason');
            }
        });
    }
};
