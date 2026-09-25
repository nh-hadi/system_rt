<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Iuran extends Model
{
    use HasFactory;

    protected $table = 'iurans';

    protected $fillable = [
        'title',
        'type',
        'amount',
        'description',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'amount' => 'decimal:2',
        ];
    }

    /**
     * Relasi ke riwayat pembayaran iuran
     */
    public function pembayaranIurans(): HasMany
    {
        return $this->hasMany(PembayaranIuran::class, 'iuran_id');
    }
}
