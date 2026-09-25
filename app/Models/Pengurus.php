<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengurus extends Model
{
    use HasFactory;

    protected $table = 'penguruses';

    protected $fillable = [
        'warga_id',
        'position',
        'rt',
        'period_start',
        'period_end',
        'sk_number',
        'status',
    ];

    /**
     * Relasi ke data individu Warga
     */
    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }
}
