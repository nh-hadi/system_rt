<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Surat extends Model
{
    use HasFactory;

    protected $table = 'surats';

    protected $fillable = [
        'letter_number',
        'warga_id',
        'type',
        'surat_template_id',
        'reason',
        'custom_data',
        'request_date',
        'status',
        'rejection_reason',
        'approved_by',
        'pdf_path',
    ];

    protected function casts(): array
    {
        return [
            'request_date' => 'date',
            'custom_data' => 'array',
        ];
    }

    /**
     * Relasi ke warga pemohon surat
     */
    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }

    /**
     * Relasi ke user/pengurus yang menyetujui surat
     */
    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /**
     * Relasi ke template surat
     */
    public function template(): BelongsTo
    {
        return $this->belongsTo(SuratTemplate::class, 'surat_template_id');
    }
}
