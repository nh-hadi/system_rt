<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatKas extends Model
{
    use HasFactory;

    protected $table = 'riwayat_kas';

    protected $fillable = [
        'type',
        'category',
        'amount',
        'transaction_date',
        'description',
        'iuran_payment_id',
        'proof_file',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
            'transaction_date' => 'date',
        ];
    }

    /**
     * Relasi ke transaksi pembayaran iuran (jika dari iuran)
     */
    public function pembayaranIuran(): BelongsTo
    {
        return $this->belongsTo(PembayaranIuran::class, 'iuran_payment_id');
    }

    /**
     * Relasi ke pengurus/user pencatat transaksi kas
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }
}
