<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MasterBlok extends Model
{
    use HasFactory;

    protected $table = 'master_bloks';

    protected $fillable = [
        'master_rt_id',
        'nama_blok',
    ];

    public function masterRt(): BelongsTo
    {
        return $this->belongsTo(MasterRt::class, 'master_rt_id');
    }

    public function rt(): BelongsTo
    {
        return $this->masterRt();
    }
}
