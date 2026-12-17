<?php

namespace App\Models;

use App\Services\IuranAllocationService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class HouseBill extends Model
{
    use HasFactory;

    public const STATUS_BELUM_LUNAS = 'BELUM_LUNAS';
    public const STATUS_LUNAS = 'LUNAS';
    public const STATUS_BEBAS = 'BEBAS';

    protected $table = 'house_bills';

    protected $fillable = [
        'house_id',
        'iuran_id',
        'payer_id',
        'period_year',
        'period_month',
        'base_amount',
        'rate_percent',
        'amount',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'base_amount' => 'decimal:2',
            'rate_percent' => 'decimal:2',
            'amount' => 'decimal:2',
        ];
    }

    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class, 'house_id');
    }

    public function iuran(): BelongsTo
    {
        return $this->belongsTo(Iuran::class, 'iuran_id');
    }

    public function payer(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'payer_id');
    }

    public function scopeUnpaid(Builder $query): Builder
    {
        return $query->where('status', self::STATUS_BELUM_LUNAS);
    }

    /**
     * Periode berjalan dan seluruh periode setelahnya.
     */
    public function scopeFuture(Builder $query): Builder
    {
        $now = now();

        return $query->where(function (Builder $q) use ($now) {
            $q->where('period_year', '>', (int) $now->year)
                ->orWhere(function (Builder $sameYear) use ($now) {
                    $sameYear->where('period_year', (int) $now->year)
                        ->where('period_month', '>=', (int) $now->month);
                });
        });
    }

    public function getPeriodLabelAttribute(): string
    {
        $month = max(1, min(12, (int) $this->period_month));

        return IuranAllocationService::MONTH_NAMES_ID[$month] . ' ' . $this->period_year;
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_LUNAS;
    }
}
