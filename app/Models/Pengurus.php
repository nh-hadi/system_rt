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
        'exit_date',
        'exit_note',
    ];

    public const STATUS_AKTIF = 'Aktif';
    public const STATUS_OFF = 'Demisioner';

    /**
     * Jabatan inti yang hanya boleh 1 orang AKTIF per unit RT.
     * Key = kunci normalisasi, value = label tampilan.
     */
    public const CORE_POSITIONS = [
        'ketua rt' => 'Ketua RT',
        'sekretaris' => 'Sekretaris RT',
        'bendahara' => 'Bendahara RT',
    ];

    /**
     * Scope pengurus berstatus aktif (menjabat).
     */
    public function scopeAktif($query)
    {
        return $query->where('status', self::STATUS_AKTIF);
    }

    /**
     * Scope mantan pengurus (OFF / Demisioner).
     */
    public function scopeOff($query)
    {
        return $query->where('status', '!=', self::STATUS_AKTIF);
    }

    /**
     * Scope filter wilayah RT yang tahan format lama ("02") maupun master ("RT 02").
     *
     * Nilai kolom rt disimpan tidak seragam, jadi kandidat diambil dari daftar nilai
     * distinct yang kuncinya cocok, lalu dipakai sebagai whereIn.
     */
    public function scopeForRt($query, ?string $rt, string $column = 'rt')
    {
        $values = self::rtColumnValues($rt, $column);
        if ($values === null) {
            return $query;
        }

        return $query->whereIn($column, $values);
    }

    /**
     * Daftar nilai kolom wilayah RT yang setara dengan $rt.
     * Mengembalikan null bila $rt kosong (tanpa filter).
     *
     * @return array<int, string>|null
     */
    public static function rtColumnValues(?string $rt, string $column = 'rt'): ?array
    {
        $key = self::rtKey($rt);
        if (trim((string) $rt) === '' || $key === '') {
            return null;
        }

        return self::query()
            ->distinct()
            ->pluck($column)
            ->filter(fn ($value) => self::rtKey($value) === $key)
            ->values()
            ->all();
    }

    /**
     * Normalisasi nilai wilayah RT menjadi kunci angka 2 digit ("RT 02", "02", "rt2" => "02").
     */
    public static function rtKey(?string $rt): string
    {
        $digits = preg_replace('/\D/', '', (string) $rt);
        return $digits !== '' ? str_pad(substr($digits, 0, 2), 2, '0', STR_PAD_LEFT) : strtolower(trim((string) $rt));
    }

    /**
     * Label wilayah RT rapi untuk tampilan ("02" => "RT 02").
     */
    public function getRtLabelAttribute(): string
    {
        $raw = trim((string) $this->rt);
        if ($raw === '') {
            return '-';
        }

        $digits = preg_replace('/\D/', '', $raw);
        return $digits !== '' ? 'RT ' . str_pad(substr($digits, 0, 2), 2, '0', STR_PAD_LEFT) : $raw;
    }

    /**
     * Normalisasi nama jabatan menjadi kunci jabatan inti (null jika bukan inti).
     */
    public static function corePositionKey(?string $position): ?string
    {
        $pos = strtolower(trim((string) $position));
        if ($pos === '') {
            return null;
        }

        if (str_contains($pos, 'ketua') && !str_contains($pos, 'wakil') && !str_contains($pos, 'rw')) {
            return 'ketua rt';
        }
        if (str_contains($pos, 'sekretaris')) {
            return 'sekretaris';
        }
        if (str_contains($pos, 'bendahara')) {
            return 'bendahara';
        }

        return null;
    }

    /**
     * Apakah jabatan pengurus cocok dengan nama role tertentu.
     *
     * Jabatan inti wajib cocok pada kunci normalisasi supaya "Wakil Ketua RT"
     * tidak dihitung sebagai "Ketua RT"; jabatan non-inti tetap substring.
     */
    public static function positionMatches(?string $position, ?string $role): bool
    {
        $pos = strtolower(trim((string) $position));
        $target = strtolower(trim((string) $role));
        if ($pos === '' || $target === '') {
            return false;
        }

        $coreKey = self::corePositionKey($target);
        if ($coreKey !== null) {
            return self::corePositionKey($pos) === $coreKey;
        }

        return str_contains($pos, $target);
    }

    /**
     * Label jabatan inti dari kunci normalisasi.
     */
    public static function corePositionLabel(?string $key): ?string
    {
        return self::CORE_POSITIONS[strtolower((string) $key)] ?? null;
    }

    /**
     * Apakah pengurus ini masih aktif menjabat.
     */
    public function isAktif(): bool
    {
        return $this->status === self::STATUS_AKTIF;
    }

    /**
     * Cast atribut
     */
    protected function casts(): array
    {
        return [
            'exit_date' => 'date',
        ];
    }

    /**
     * Relasi ke data individu Warga
     */
    public function warga(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }
}
