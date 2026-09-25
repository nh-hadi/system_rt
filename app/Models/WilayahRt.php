<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class WilayahRt extends Model
{
    use HasFactory;

    protected $table = 'wilayah_rts';

    protected $fillable = [
        'nomor_rt',
        'nomor_rw',
        'nama_ketua_rt',
        'phone_ketua',
        'keterangan',
        'is_active',
        'order_num',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];
}
