<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PaymentMethod extends Model
{
    use HasFactory;

    protected $table = 'payment_methods';

    protected $fillable = [
        'category',
        'name',
        'code',
        'account_number',
        'account_name',
        'qr_image',
        'instructions',
        'is_active',
        'order_num',
    ];

    protected function casts(): array
    {
        return [
            'is_active' => 'boolean',
            'order_num' => 'integer',
        ];
    }

    /**
     * Scope untuk mengambil hanya metode yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }
}
