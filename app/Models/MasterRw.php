<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class MasterRw extends Model
{
    use HasFactory;

    protected $table = 'master_rws';

    protected $fillable = [
        'nama_rw',
    ];
}
