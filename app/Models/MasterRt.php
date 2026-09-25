<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterRt extends Model
{
    use HasFactory;

    protected $table = 'master_rts';

    protected $fillable = [
        'nama_rt',
    ];

    public function bloks()
    {
        return $this->hasMany(MasterBlok::class, 'master_rt_id');
    }
}
