<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasterRumah extends Model
{
    use HasFactory;

    protected $table = 'master_rumahs';

    protected $fillable = [
        'master_blok_id',
        'nomor_rumah',
    ];

    public function masterBlok(): BelongsTo
    {
        return $this->belongsTo(MasterBlok::class, 'master_blok_id');
    }
}
