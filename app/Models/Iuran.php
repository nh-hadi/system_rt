<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Iuran extends Model
{
    use HasFactory;

    protected $table = 'iurans';

    protected $fillable = [
        'iuran_year_id',
        'title',
        'type',
        'amount',
        'yearly_amounts',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'yearly_amounts' => 'array',
        ];
    }

    /**
     * Ambil nominal tarif iuran untuk tahun tertentu (fallback ke amount default).
     */
    public function getAmountForYear(?int $year = null): float
    {
        if ($year !== null && is_array($this->yearly_amounts)) {
            $key = (string) $year;
            if (array_key_exists($key, $this->yearly_amounts) && $this->yearly_amounts[$key] !== null && $this->yearly_amounts[$key] !== '') {
                return (float) $this->yearly_amounts[$key];
            }
        }

        return (float) ($this->amount ?? 0);
    }

    /**
     * Relasi ke tahun anggaran iuran
     */
    public function iuranYear(): BelongsTo
    {
        return $this->belongsTo(IuranYear::class, 'iuran_year_id');
    }

    /**
     * Relasi ke riwayat pembayaran iuran
     */
    public function pembayaranIurans(): HasMany
    {
        return $this->hasMany(PembayaranIuran::class, 'iuran_id');
    }
}
