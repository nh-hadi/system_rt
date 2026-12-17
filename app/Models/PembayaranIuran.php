<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PembayaranIuran extends Model
{
    use HasFactory;

    protected $table = 'pembayaran_iurans';

    protected $fillable = [
        'iuran_id',
        'kartu_keluarga_id',
        'warga_id',
        'amount_paid',
        'period_month',
        'payment_date',
        'payment_method',
        'proof_file',
        'note',
        'status',
        'verified_by',
        'verified_at',
        'rejection_reason',
    ];

    protected function casts(): array
    {
        return [
            'amount_paid' => 'decimal:2',
            'payment_date' => 'date',
            'verified_at' => 'datetime',
        ];
    }

    /**
     * Relasi ke program Iuran
     */
    public function iuran(): BelongsTo
    {
        return $this->belongsTo(Iuran::class, 'iuran_id');
    }

    /**
     * Relasi ke Kartu Keluarga
     */
    public function kartuKeluarga(): BelongsTo
    {
        return $this->belongsTo(KartuKeluarga::class, 'kartu_keluarga_id');
    }

    /**
     * Relasi ke Warga pembayar
     */
    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }

    /**
     * Relasi ke User pengurus yang memverifikasi
     */
    public function verifier(): BelongsTo
    {
        return $this->belongsTo(User::class, 'verified_by');
    }

    /**
     * Relasi ke pesan/chat audit terkait pembayaran ini
     */
    public function messages()
    {
        return $this->hasMany(Message::class, 'pembayaran_iuran_id');
    }

    /**
     * Relasi ke pencatatan riwayat kas jika otomatis masuk kas
     */
    public function riwayatKas(): HasOne
    {
        return $this->hasOne(RiwayatKas::class, 'iuran_payment_id');
    }

    /**
     * Tampilkan rentang periode penuh jika nominal bayar mencakup lebih dari 1 bulan.
     */
    public function getDisplayPeriodAttribute(): string
    {
        $raw = trim((string) $this->period_month);
        if ($raw === '' || str_contains($raw, 's/d') || str_contains($raw, ',')) {
            return $raw !== '' ? $raw : '-';
        }

        $parsed = \App\Services\IuranAllocationService::parsePeriod($raw, $this->payment_date?->format('Y-m-d'));
        $tarif = (float) ($this->iuran?->getAmountForYear($parsed['year'] ?? null) ?? $this->iuran?->amount ?? 0);
        $paid = (float) ($this->amount_paid ?? 0);

        if ($tarif <= 0 || $paid <= $tarif || !$parsed['month'] || !$parsed['year']) {
            return $raw;
        }

        $monthsCount = (int) ceil($paid / $tarif);
        if ($monthsCount <= 1) {
            return $raw;
        }

        $indoMonths = [
            1 => 'Januari', 2 => 'Februari', 3 => 'Maret', 4 => 'April',
            5 => 'Mei', 6 => 'Juni', 7 => 'Juli', 8 => 'Agustus',
            9 => 'September', 10 => 'Oktober', 11 => 'November', 12 => 'Desember',
        ];

        $startM = (int) $parsed['month'];
        $startY = (int) $parsed['year'];
        $totalIdx = ($startY * 12 + ($startM - 1)) + ($monthsCount - 1);
        $endY = intdiv($totalIdx, 12);
        $endM = ($totalIdx % 12) + 1;

        return ($indoMonths[$startM] ?? $startM) . ' ' . $startY . ' s/d ' . ($indoMonths[$endM] ?? $endM) . ' ' . $endY;
    }
}
