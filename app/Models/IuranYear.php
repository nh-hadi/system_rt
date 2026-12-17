<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class IuranYear extends Model
{
    use HasFactory;

    protected $table = 'iuran_years';

    protected $fillable = [
        'year',
        'is_closed',
        'notes',
    ];

    protected function casts(): array
    {
        return [
            'year' => 'integer',
            'is_closed' => 'boolean',
        ];
    }

    /**
     * Relasi ke program iuran pada tahun anggaran ini.
     */
    public function iurans(): HasMany
    {
        return $this->hasMany(Iuran::class, 'iuran_year_id');
    }

    /**
     * Pastikan minimal tahun berjalan tersedia jika tabel masih kosong.
     */
    public static function ensureDefaults(): void
    {
        if (static::count() === 0) {
            $currentYear = (int) date('Y');
            foreach ([$currentYear - 1, $currentYear, $currentYear + 1] as $y) {
                static::firstOrCreate(['year' => $y], ['is_closed' => false]);
            }
        }
    }
}
