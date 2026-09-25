<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class KartuKeluarga extends Model
{
    use HasFactory;

    protected $table = 'kartu_keluargas';

    protected $fillable = [
        'no_kk',
        'residence_status',
        'status_ekonomi',
        'house_number',
        'address',
        'rt_rw',
    ];

    /**
     * Enkripsi otomatis untuk no_kk
     */
    protected function casts(): array
    {
        return [
            'no_kk' => 'encrypted',
        ];
    }

    /**
     * Relasi ke seluruh anggota keluarga dalam KK ini
     */
    public function wargas(): HasMany
    {
        return $this->hasMany(Warga::class, 'kartu_keluarga_id');
    }

    /**
     * Relasi khusus mendapatkan Kepala Keluarga
     */
    public function kepalaKeluarga(): HasOne
    {
        return $this->hasOne(Warga::class, 'kartu_keluarga_id')->where('is_head_of_family', true);
    }

    /**
     * Relasi ke riwayat pembayaran iuran KK
     */
    public function pembayaranIurans(): HasMany
    {
        return $this->hasMany(PembayaranIuran::class, 'kartu_keluarga_id');
    }
}
