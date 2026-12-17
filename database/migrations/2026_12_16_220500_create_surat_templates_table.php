<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('surat_templates', function (Blueprint $table) {
            $table->id();
            $table->string('name', 191);
            $table->string('code', 30)->default('SK');
            $table->string('title', 191);
            $table->text('kop_header')->nullable();
            $table->text('opening_text')->nullable();
            $table->text('body_text')->nullable();
            $table->text('closing_text')->nullable();
            $table->json('visible_fields')->nullable();
            $table->boolean('show_pemohon_ttd')->default(true);
            $table->boolean('show_rt_ttd')->default(true);
            $table->boolean('show_rw_ttd')->default(true);
            $table->string('rt_name', 120)->nullable();
            $table->string('rw_name', 120)->nullable();
            $table->string('city_name', 100)->default('Bekasi');
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();
        });

        Schema::table('surats', function (Blueprint $table) {
            $table->foreignId('surat_template_id')
                ->nullable()
                ->after('type')
                ->constrained('surat_templates')
                ->nullOnDelete();
            $table->json('custom_data')->nullable()->after('reason');
        });

        $defaultFields = json_encode([
            'nama_lengkap',
            'jenis_kelamin',
            'tempat_tgl_lahir',
            'no_kk_ktp',
            'pekerjaan',
            'agama',
            'kewarganegaraan',
            'alamat',
        ]);

        $defaultKop = "RUKUN TETANGGA\nRT 02 RW 09 CLUSTER ORCHID E\nHARVEST CITY, DESA CIKARAGEMAN, KEC. SETU, BEKASI - 17320";
        $defaultOpening = "Yang bertanda tangan di bawah ini RT. 02, RW. 09 Desa Cikarageman Kecamatan Setu Kabupaten Bekasi, menerangkan bahwa :";

        $now = now();
        DB::table('surat_templates')->insert([
            [
                'name' => 'Surat Keterangan Tidak Mampu',
                'code' => 'SKTM',
                'title' => 'SURAT KETERANGAN TIDAK MAMPU',
                'kop_header' => $defaultKop,
                'opening_text' => $defaultOpening,
                'body_text' => 'Adalah warga kami dengan status ekonomi tergolong TIDAK MAMPU, dan kondisi rumah sangat sederhana serta pemenuhan makan sehari-hari sangat sulit.',
                'closing_text' => 'Demikian surat keterangan tidak mampu ini dibuat untuk dipergunakan sebagaimana mestinya.',
                'visible_fields' => $defaultFields,
                'show_pemohon_ttd' => true,
                'show_rt_ttd' => true,
                'show_rw_ttd' => true,
                'rt_name' => 'Kamdono',
                'rw_name' => 'Budi Tegas',
                'city_name' => 'Bekasi',
                'is_active' => true,
                'sort_order' => 1,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Surat Keterangan Domisili',
                'code' => 'SKD',
                'title' => 'SURAT KETERANGAN DOMISILI',
                'kop_header' => $defaultKop,
                'opening_text' => $defaultOpening,
                'body_text' => 'Adalah benar warga kami yang berdomisili dan bertempat tinggal di lingkungan RT. 02 RW. 09 Desa Cikarageman Kecamatan Setu Kabupaten Bekasi.',
                'closing_text' => 'Demikian surat keterangan domisili ini dibuat untuk dipergunakan sebagaimana mestinya.',
                'visible_fields' => $defaultFields,
                'show_pemohon_ttd' => true,
                'show_rt_ttd' => true,
                'show_rw_ttd' => true,
                'rt_name' => 'Kamdono',
                'rw_name' => 'Budi Tegas',
                'city_name' => 'Bekasi',
                'is_active' => true,
                'sort_order' => 2,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Surat Pengantar KTP / KK',
                'code' => 'SKP',
                'title' => 'SURAT PENGANTAR KTP / KK',
                'kop_header' => $defaultKop,
                'opening_text' => $defaultOpening,
                'body_text' => 'Adalah benar warga kami yang mengajukan permohonan pengantar pembuatan/perubahan KTP atau Kartu Keluarga.',
                'closing_text' => 'Demikian surat pengantar ini dibuat untuk dipergunakan sebagaimana mestinya.',
                'visible_fields' => $defaultFields,
                'show_pemohon_ttd' => true,
                'show_rt_ttd' => true,
                'show_rw_ttd' => true,
                'rt_name' => 'Kamdono',
                'rw_name' => 'Budi Tegas',
                'city_name' => 'Bekasi',
                'is_active' => true,
                'sort_order' => 3,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Surat Pengantar SKCK',
                'code' => 'SKP',
                'title' => 'SURAT PENGANTAR SKCK',
                'kop_header' => $defaultKop,
                'opening_text' => $defaultOpening,
                'body_text' => 'Adalah benar warga kami yang berkelakuan baik dan membutuhkan surat pengantar untuk keperluan pengurusan SKCK.',
                'closing_text' => 'Demikian surat pengantar ini dibuat untuk dipergunakan sebagaimana mestinya.',
                'visible_fields' => $defaultFields,
                'show_pemohon_ttd' => true,
                'show_rt_ttd' => true,
                'show_rw_ttd' => true,
                'rt_name' => 'Kamdono',
                'rw_name' => 'Budi Tegas',
                'city_name' => 'Bekasi',
                'is_active' => true,
                'sort_order' => 4,
                'created_at' => $now,
                'updated_at' => $now,
            ],
            [
                'name' => 'Surat Keterangan Usaha (SKU)',
                'code' => 'SKU',
                'title' => 'SURAT KETERANGAN USAHA',
                'kop_header' => $defaultKop,
                'opening_text' => $defaultOpening,
                'body_text' => 'Adalah benar warga kami yang memiliki dan menjalankan usaha di lingkungan RT. 02 RW. 09 Desa Cikarageman Kecamatan Setu Kabupaten Bekasi.',
                'closing_text' => 'Demikian surat keterangan usaha ini dibuat untuk dipergunakan sebagaimana mestinya.',
                'visible_fields' => $defaultFields,
                'show_pemohon_ttd' => true,
                'show_rt_ttd' => true,
                'show_rw_ttd' => true,
                'rt_name' => 'Kamdono',
                'rw_name' => 'Budi Tegas',
                'city_name' => 'Bekasi',
                'is_active' => true,
                'sort_order' => 5,
                'created_at' => $now,
                'updated_at' => $now,
            ],
        ]);
    }

    public function down(): void
    {
        Schema::table('surats', function (Blueprint $table) {
            $table->dropConstrainedForeignId('surat_template_id');
            $table->dropColumn('custom_data');
        });

        Schema::dropIfExists('surat_templates');
    }
};
