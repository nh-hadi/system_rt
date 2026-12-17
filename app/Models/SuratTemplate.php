<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SuratTemplate extends Model
{
    use HasFactory;

    protected $table = 'surat_templates';

    protected $fillable = [
        'name',
        'code',
        'title',
        'kop_header',
        'opening_text',
        'body_text',
        'closing_text',
        'visible_fields',
        'show_pemohon_ttd',
        'show_rt_ttd',
        'show_rw_ttd',
        'rt_name',
        'rw_name',
        'city_name',
        'is_active',
        'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'visible_fields' => 'array',
            'show_pemohon_ttd' => 'boolean',
            'show_rt_ttd' => 'boolean',
            'show_rw_ttd' => 'boolean',
            'is_active' => 'boolean',
        ];
    }

    public static function availableFields(): array
    {
        return [
            'nama_lengkap' => 'Nama Lengkap',
            'jenis_kelamin' => 'Jenis Kelamin',
            'tempat_tgl_lahir' => 'Tempat / Tgl Lahir',
            'no_kk_ktp' => 'No. KK / KTP',
            'pekerjaan' => 'Pekerjaan',
            'agama' => 'Agama',
            'kewarganegaraan' => 'Kewarganegaraan',
            'alamat' => 'Alamat Lengkap',
            'keperluan' => 'Keperluan / Alasan',
        ];
    }

    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class, 'surat_template_id');
    }
}
