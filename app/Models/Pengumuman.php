<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Pengumuman extends Model
{
    use HasFactory;

    protected $table = 'pengumumans';

    protected $fillable = [
        'title',
        'category',
        'content',
        'event_date',
        'location',
        'attachment',
        'is_pinned',
        'author_id',
    ];

    protected function casts(): array
    {
        return [
            'event_date' => 'datetime',
            'is_pinned' => 'boolean',
        ];
    }

    /**
     * Relasi ke pengurus/user pembuat pengumuman
     */
    public function author(): BelongsTo
    {
        return $this->belongsTo(User::class, 'author_id');
    }
}
