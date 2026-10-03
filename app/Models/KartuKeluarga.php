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
        'residence_status',
        'status_ekonomi',
        'house_number',
        'blok',
        'nomor_rumah',
        'rt',
        'rw',
        'address',
        'rt_rw',
    ];

    /**
     * Boot model untuk sinkronisasi otomatis house_number dan rt_rw
     */
    protected static function booted(): void
    {
        static::saving(function (self $kk) {
            // Bersihkan kolom blok agar langsung murni (misal: E1, E13)
            if (!empty($kk->blok)) {
                $kk->blok = preg_replace('/^Blok\s+/i', '', trim($kk->blok));
                if (strtolower($kk->blok) === 'no' || strtolower($kk->blok) === 'nomor') {
                    $kk->blok = null;
                }
            }

            // Bersihkan nomor_rumah agar angka murni (misal: 10, 35)
            if (!empty($kk->nomor_rumah)) {
                $kk->nomor_rumah = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($kk->nomor_rumah));
                if (empty($kk->nomor_rumah) || strtolower($kk->nomor_rumah) === 'no' || strtolower($kk->nomor_rumah) === 'no.') {
                    $kk->nomor_rumah = null;
                }
            }

            // Bersihkan RT agar angka murni (misal: 02, 05)
            if (!empty($kk->rt)) {
                $digits = preg_replace('/\D/', '', $kk->rt);
                $kk->rt = !empty($digits) ? str_pad($digits, 2, '0', STR_PAD_LEFT) : null;
            }

            // Bersihkan RW agar angka murni (misal: 09)
            if (!empty($kk->rw)) {
                $digits = preg_replace('/\D/', '', $kk->rw);
                $kk->rw = !empty($digits) ? str_pad($digits, 2, '0', STR_PAD_LEFT) : null;
            }

            // 1. Sinkronisasi Blok & Nomor Rumah <-> house_number
            if (!empty($kk->blok) || !empty($kk->nomor_rumah)) {
                $b = trim($kk->blok ?? '');
                $nr = trim($kk->nomor_rumah ?? '');
                $kk->house_number = trim(($b ? $b . ' ' : '') . ($nr ? 'No. ' . $nr : ''));
            } elseif (!empty($kk->house_number)) {
                if (preg_match('/^(?:no\.?|nomor)\s*([0-9A-Za-z\.\/\-]+)$/i', $kk->house_number, $m)) {
                    $kk->blok = null;
                    $kk->nomor_rumah = trim($m[1]);
                } elseif (preg_match('/^(?:blok\s+)?([A-Za-z0-9\/\-]+)\s*(?:,\s*)?(?:no\.?|nomor|\s)\s*([0-9A-Za-z\.\/\-]+)?$/i', $kk->house_number, $matches)) {
                    $b = preg_replace('/^Blok\s+/i', '', trim($matches[1] ?? ''));
                    $kk->blok = (strtolower($b) === 'no' || strtolower($b) === 'nomor') ? null : $b;
                    if (!empty($matches[2])) {
                        $kk->nomor_rumah = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($matches[2]));
                    }
                }
            }

            // 2. Sinkronisasi RT & RW <-> rt_rw
            $rtVal = !empty($kk->rt) ? 'RT ' . $kk->rt : 'RT 02';
            $rwVal = !empty($kk->rw) ? 'RW ' . $kk->rw : 'RW 09';
            $kk->rt_rw = "{$rtVal} / {$rwVal}";
        });
    }

    /**
     * Casts atribut model
     */
    protected function casts(): array
    {
        return [];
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
