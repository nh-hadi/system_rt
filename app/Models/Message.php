<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Message extends Model
{
    use HasFactory;

    protected $table = 'messages';

    protected $fillable = [
        'sender_id',
        'recipient_id',
        'recipient_role',
        'category',
        'subject',
        'body',
        'attachment',
        'message_type',
        'meta_data',
        'is_read',
        'read_at',
        'parent_id',
        'pembayaran_iuran_id',
    ];

    protected function casts(): array
    {
        return [
            'is_read' => 'boolean',
            'read_at' => 'datetime',
            'meta_data' => 'array',
        ];
    }

    public function sender()
    {
        return $this->belongsTo(User::class, 'sender_id');
    }

    public function recipient()
    {
        return $this->belongsTo(User::class, 'recipient_id');
    }

    public function parent()
    {
        return $this->belongsTo(Message::class, 'parent_id');
    }

    public function replies()
    {
        return $this->hasMany(Message::class, 'parent_id')->latest();
    }

    public function pembayaranIuran()
    {
        return $this->belongsTo(PembayaranIuran::class, 'pembayaran_iuran_id');
    }
}
