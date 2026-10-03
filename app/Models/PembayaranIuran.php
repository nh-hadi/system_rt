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
}
