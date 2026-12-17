<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Warga extends Model
{
    use HasFactory;

    public const STATUS_AKTIF = 'AKTIF';
    public const STATUS_NON_AKTIF = 'NON-AKTIF';

    protected $table = 'wargas';

    protected $fillable = [
        'kartu_keluarga_id',
        'nik',
        'name',
        'gender',
        'birthplace',
        'birthdate',
        'religion',
        'job',
        'phone',
        'blok',
        'nomor_rumah',
        'rt',
        'rw',
        'relation',
        'photo',
        'is_head_of_family',
        'status',
    ];

    /**
     * Booted hook untuk normalisasi blok murni
     */
    protected static function booted(): void
    {
        static::creating(function (self $w) {
            // Jika blok, nomor_rumah, rt, rw kosong tapi ada kartuKeluarga, otomatis isi dari KK
            if ($w->kartu_keluarga_id && (empty($w->blok) || empty($w->rt))) {
                $kk = $w->kartuKeluarga ?: KartuKeluarga::find($w->kartu_keluarga_id);
                if ($kk) {
                    if (empty($w->blok)) $w->blok = $kk->blok;
                    if (empty($w->nomor_rumah)) $w->nomor_rumah = $kk->nomor_rumah;
                    if (empty($w->rt)) $w->rt = $kk->rt;
                    if (empty($w->rw)) $w->rw = $kk->rw;
                }
            }
        });

        static::saving(function (self $w) {
            if (!empty($w->blok)) {
                $w->blok = preg_replace('/^Blok\s+/i', '', trim($w->blok));
                if (strtolower($w->blok) === 'no' || strtolower($w->blok) === 'nomor') {
                    $w->blok = null;
                }
            }
            if (!empty($w->nomor_rumah)) {
                $w->nomor_rumah = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($w->nomor_rumah));
                if (empty($w->nomor_rumah) || strtolower($w->nomor_rumah) === 'no' || strtolower($w->nomor_rumah) === 'no.') {
                    $w->nomor_rumah = null;
                }
            }
            if (!empty($w->rt)) {
                $digits = preg_replace('/\D/', '', $w->rt);
                $w->rt = !empty($digits) ? str_pad($digits, 2, '0', STR_PAD_LEFT) : null;
            }
            if (!empty($w->rw)) {
                $digits = preg_replace('/\D/', '', $w->rw);
                $w->rw = !empty($digits) ? str_pad($digits, 2, '0', STR_PAD_LEFT) : null;
            }
        });
    }

    /**
     * Enkripsi data sensitif NIK & Telepon
     */
    protected function casts(): array
    {
        return [
            'nik' => 'encrypted',
            'phone' => 'encrypted',
            'birthdate' => 'date',
            'is_head_of_family' => 'boolean',
        ];
    }

    /**
     * Relasi ke Kartu Keluarga
     */
    public function kartuKeluarga(): BelongsTo
    {
        return $this->belongsTo(KartuKeluarga::class, 'kartu_keluarga_id');
    }

    /**
     * Accessor Blok tempat tinggal (prioritas kolom fisik warga, fallback ke KK)
     */
    public function getBlokAttribute($value): ?string
    {
        return $value ? preg_replace('/^Blok\s+/i', '', trim($value)) : $this->kartuKeluarga?->blok;
    }

    /**
     * Accessor Nomor Rumah (prioritas kolom fisik warga, fallback ke KK)
     */
    public function getNomorRumahAttribute($value): ?string
    {
        return $value ?: $this->kartuKeluarga?->nomor_rumah;
    }

    /**
     * Accessor Wilayah RT (prioritas kolom fisik warga, fallback ke KK)
     */
    public function getRtAttribute($value): ?string
    {
        return $value ?: $this->kartuKeluarga?->rt;
    }

    /**
     * Accessor Wilayah RW (prioritas kolom fisik warga, fallback ke KK)
     */
    public function getRwAttribute($value): ?string
    {
        return $value ?: $this->kartuKeluarga?->rw;
    }

    /**
     * Accessor Alamat Lengkap Rumah / Blok
     */
    public function getHouseNumberAttribute(): ?string
    {
        $b = $this->blok;
        $nr = $this->nomor_rumah;
        if ($b || $nr) {
            return trim("{$b} {$nr}");
        }
        return $this->kartuKeluarga?->house_number;
    }

    /**
     * Relasi jika warga ini menjadi Pengurus RT
     */
    public function pengurus(): HasOne
    {
        return $this->hasOne(Pengurus::class, 'warga_id');
    }

    /**
     * Relasi ke akun User login
     */
    public function user(): HasOne
    {
        return $this->hasOne(User::class, 'warga_id');
    }

    /**
     * Nomor WhatsApp standar internasional untuk wa.me URL (contoh: 6281234567890)
     */
    public function getWaNumberAttribute(): ?string
    {
        $phone = $this->phone;
        if (empty($phone)) {
            return null;
        }

        $clean = preg_replace('/[^0-9]/', '', (string)$phone);
        if (empty($clean)) {
            return null;
        }

        if (str_starts_with($clean, '62')) {
            return $clean;
        } elseif (str_starts_with($clean, '0')) {
            return '62' . substr($clean, 1);
        } elseif (str_starts_with($clean, '8')) {
            return '62' . $clean;
        }

        return $clean;
    }

    /**
     * Tampilan nomor telepon rapi dengan kode negara Indonesia (+62 8xx-xxxx-xxxx)
     */
    public function getFormattedPhoneAttribute(): ?string
    {
        $phone = $this->phone;
        if (empty($phone)) {
            return null;
        }

        $clean = preg_replace('/[^0-9]/', '', (string)$phone);
        if (empty($clean)) {
            return (string)$phone;
        }

        if (str_starts_with($clean, '62')) {
            $national = substr($clean, 2);
        } elseif (str_starts_with($clean, '0')) {
            $national = substr($clean, 1);
        } elseif (str_starts_with($clean, '8')) {
            $national = $clean;
        } else {
            $national = $clean;
        }

        if (strlen($national) >= 9) {
            $prefix = substr($national, 0, 3);
            $mid = substr($national, 3, 4);
            $end = substr($national, 7);
            return "+62 {$prefix}-{$mid}-{$end}";
        }

        return '+62 ' . $national;
    }

    /**
     * Helper static untuk mengubah nomor telepon inputan menjadi format kode Indonesia (+62...)
     */
    public static function formatIndonesianPhone(?string $phone): ?string
    {
        if (empty($phone)) {
            return null;
        }

        $clean = preg_replace('/[^0-9]/', '', (string)$phone);
        if (empty($clean)) {
            return null;
        }

        if (str_starts_with($clean, '62')) {
            return '+62' . substr($clean, 2);
        } elseif (str_starts_with($clean, '0')) {
            return '+62' . substr($clean, 1);
        } elseif (str_starts_with($clean, '8')) {
            return '+62' . $clean;
        }

        return '+' . $clean;
    }

    /**
     * Relasi ke surat pengantar yang diajukan oleh warga ini
     */
    public function surats(): HasMany
    {
        return $this->hasMany(Surat::class, 'warga_id');
    }

    /**
     * Unit rumah yang dimiliki warga ini (bisa lebih dari satu).
     */
    public function ownedHouses(): HasMany
    {
        return $this->hasMany(House::class, 'owner_id');
    }
    /**
     * Seluruh riwayat huni warga ini sebagai penyewa/penghuni.
     */
    public function tenancies(): HasMany
    {
        return $this->hasMany(Tenancy::class, 'resident_id');
    }

    /**
     * Hunian aktif saat ini (null bila tidak sedang menempati unit mana pun).
     */
    public function activeTenancy(): ?Tenancy
    {
        return $this->tenancies()->active()->latest('start_date')->first();
    }

    /**
     * Rumah utama yang dipakai untuk login pemantauan.
     */
    public function primaryHouse(): ?House
    {
        return $this->ownedHouses()->primary()->first();
    }}

