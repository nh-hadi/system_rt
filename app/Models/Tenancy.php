<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Tenancy extends Model
{
    use HasFactory;

    public const STATUS_AKTIF = 'AKTIF';
    public const STATUS_SELESAI = 'SELESAI';

    protected $table = 'tenancies';

    protected $fillable = [
        'house_id',
        'resident_id',
        'start_date',
        'end_date',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'start_date' => 'date',
            'end_date' => 'date',
        ];
    }

    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class, 'house_id');
    }

    public function resident(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'resident_id');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    public function getPeriodLabelAttribute(): string
    {
        $start = $this->start_date?->locale('id')->translatedFormat('d M Y') ?? '-';
        $end = $this->end_date?->locale('id')->translatedFormat('d M Y') ?? 'Sekarang';

        return "{$start} - {$end}";
    }
}
