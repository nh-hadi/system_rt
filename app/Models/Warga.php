<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warga extends Model
{
    use HasFactory;

    protected $table = 'wargas';

    protected $fillable = [
        'kartu_keluarga_id',
        'nik',
        'name',
        'gender',
        'birthplace',
        'birthdate',
        'religion',
        'job',
        'phone',
        'relation',
        'photo',
        'is_head_of_family',
    ];

    /**
     * Enkripsi data sensitif NIK & Telepon
     */
    protected function casts(): array
    {
        return [
            'nik' => 'encrypted',
            'phone' => 'encrypted',
            'birthdate' => 'date',
            'is_head_of_family' => 'boolean',
        ];
    }

    /**
     * Relasi ke Kartu Keluarga
     */
    public function kartuKeluarga(): BelongsTo
    {
        return $this->belongsTo(KartuKeluarga::class, 'kartu_keluarga_id');
    }

    /**
     * Relasi jika warga ini menjadi Pengurus RT
     */
    public function pengurus(): HasOne
    {
        return $this->hasOne(Pengurus::class, 'warga_id');
    }

    /**
     * Relasi ke akun User login
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'warga_id');
    }

    /**
     * Relasi ke surat pengantar yang diajukan oleh warga ini
     */
    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class, 'warga_id');
    }
}
