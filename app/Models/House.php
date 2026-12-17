<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\DB;

class House extends Model
{
    use HasFactory;

    public const DEFAULT_PASSWORD = '12345678';

    public const OCCUPANCY_MILIK_SENDIRI = 'MILIK_SENDIRI';
    public const OCCUPANCY_DISEWAKAN = 'DISEWAKAN';

    public const RENTAL_TERISI = 'TERISI';
    public const RENTAL_KOSONG = 'KOSONG';

    public const CATEGORY_REGULER = 'REGULER';
    public const CATEGORY_NON_REGULER = 'NON_REGULER';

    protected $table = 'houses';

    protected $fillable = [
        'is_active',
        'rw',
        'rt',
        'blok',
        'no_rumah',
        'username',
        'password',
        'password_changed',
        'owner_id',
        'occupancy_type',
        'rental_status',
        'condition_status',
        'is_primary_home',
        'is_login_enabled',
        'occupied_since',
    ];

    protected $hidden = [
        'password',
    ];

    protected function casts(): array
    {
        return [
            'password' => 'hashed',
            'password_changed' => 'boolean',
            'is_primary_home' => 'boolean',
            'is_login_enabled' => 'boolean',
            'occupied_since' => 'date',
        ];
    }

    /**
     * Normalisasi wilayah & identitas unit sebelum disimpan, lalu susun username login.
     */
    protected static function booted(): void
    {
        static::saving(function (self $house) {
            if (!empty($house->rt)) {
                $digits = preg_replace('/\D/', '', (string) $house->rt);
                $house->rt = $digits !== '' ? str_pad(substr($digits, 0, 2), 2, '0', STR_PAD_LEFT) : null;
            }

            if (!empty($house->rw)) {
                $digits = preg_replace('/\D/', '', (string) $house->rw);
                $house->rw = $digits !== '' ? str_pad(substr($digits, 0, 2), 2, '0', STR_PAD_LEFT) : '09';
            }

            if (!empty($house->blok)) {
                $house->blok = preg_replace('/^Blok\s+/i', '', trim((string) $house->blok));
            }

            if (!empty($house->no_rumah)) {
                $house->no_rumah = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim((string) $house->no_rumah));
            }

            // Username mengikuti kode unit fisik: "E4/01".
            if (!empty($house->blok) && !empty($house->no_rumah)) {
                $house->username = self::buildUsername($house->blok, $house->no_rumah);
            }
        });
    }

    /**
     * Username kanonik untuk sebuah unit: "E4" + "01" => "E4/01".
     */
    public static function buildUsername(string $blok, string $noRumah): string
    {
        $cleanBlok = strtoupper(preg_replace('/^Blok\s+/i', '', trim($blok)));
        $cleanNo = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($noRumah));

        return $cleanBlok . '/' . $cleanNo;
    }

    /**
     * Password default hashed untuk unit baru / hasil reset pengurus.
     */
    public static function defaultPasswordHash(): string
    {
        return bcrypt(self::DEFAULT_PASSWORD);
    }

    public function owner(): BelongsTo
    {
        return $this->belongsTo(Warga::class, 'owner_id');
    }

    public function tenancies(): HasMany
    {
        return $this->hasMany(Tenancy::class, 'house_id');
    }

    public function bills(): HasMany
    {
        return $this->hasMany(HouseBill::class, 'house_id');
    }

    public function activeTenancy(): ?Tenancy
    {
        return $this->tenancies->firstWhere('status', Tenancy::STATUS_AKTIF)
            ?? $this->tenancies()->where('status', Tenancy::STATUS_AKTIF)->first();
    }
    public function activeTenant(): ?Warga
    {
        return $this->activeTenancy()?->resident;
    }

    /**
     * Penyewa yang tercatat pada rumah (hanya untuk unit berstatus DISEWAKAN).
     */
    public function tenant(): ?Warga
    {
        return $this->occupancy_type === self::OCCUPANCY_DISEWAKAN ? $this->activeTenant() : null;
    }

    public function isOwned(): bool
    {
        return $this->occupancy_type === self::OCCUPANCY_MILIK_SENDIRI;
    }

    public function isRentedOut(): bool
    {
        return $this->occupancy_type === self::OCCUPANCY_DISEWAKAN;
    }

    public function isVacant(): bool
    {
        return $this->rental_status === self::RENTAL_KOSONG;
    }

    /**
     * Nama tampilan unit: "E4 No. 01".
     */
    public function getUnitLabelAttribute(): string
    {
        return trim(sprintf('%s No. %s', (string) $this->blok, (string) $this->no_rumah));
    }

    /**
     * Alamat ringkas siap tampil: "E4 No. 01 (RT 02 / RW 09)".
     */
    public function getAddressLabelAttribute(): string
    {
        $rt = $this->rt ? 'RT ' . $this->rt : 'RT -';
        $rw = $this->rw ? 'RW ' . $this->rw : 'RW 09';

        return $this->unit_label . " ({$rt} / {$rw})";
    }

    public function getResidencyCategoryLabelAttribute(): string
    {
        return $this->residency_category === self::CATEGORY_NON_REGULER ? 'Non Reguler' : 'Reguler';
    }

    public function getOccupancyLabelAttribute(): string
    {
        if ($this->isOwned()) {
            return 'Milik Sendiri';
        }

        return $this->rental_status === self::RENTAL_TERISI ? 'Sewa Terisi' : 'Sewa Kosong';
    }

    /**
     * Status password untuk badge tabel: "Default" atau "Sudah Diganti".
     */
    public function getPasswordStatusLabelAttribute(): string
    {
        return $this->password_changed ? 'Sudah Diganti' : 'Default';
    }

    public function scopeForRt(Builder $query, ?string $rt): Builder
    {
        if (trim((string) $rt) === '') {
            return $query;
        }

        return $query->where('rt', Pengurus::rtKey($rt));
    }

    /**
     * Rumah yang menjadi akun monitoring utama dari seorang pemilik.
     */
    public function scopePrimary(Builder $query): Builder
    {
        return $query->where('is_primary_home', true);
    }

    /**
     * Urutkan unit per blok lalu nomor rumah secara numerik.
     * CAST AS UNSIGNED hanya valid di MySQL, jadi driver lain memakai urutan teks.
     */
    public function scopeOrdered(Builder $query): Builder
    {
        $numeric = $query->getConnection()->getDriverName() === 'mysql'
            ? 'CAST(no_rumah AS UNSIGNED)'
            : 'no_rumah';

        return $query->orderBy('blok')->orderByRaw($numeric . ' ASC');
    }

    public function scopeRentedVacant(Builder $query): Builder
    {
        return $query->where('occupancy_type', self::OCCUPANCY_DISEWAKAN)
            ->where('rental_status', self::RENTAL_KOSONG);
    }

    /**
     * Set ulang password unit ke default dan tandai belum diganti.
     */
    public function resetPassword(): void
    {
        DB::transaction(function () {
            $defaultHash = self::defaultPasswordHash();
            $this->forceFill([
                'password' => $defaultHash,
                'password_changed' => false,
            ])->save();

            $accountEmail = strtolower(str_replace('/', '-', (string) $this->username)) . '@hunian.rt.local';
            \App\Models\User::where('email', $accountEmail)->update([
                'password' => $defaultHash,
            ]);
        });
    }

    /**
     * Ringkasan kartu statistik Master Rumah untuk satu wilayah RT (null = semua RT).
     *
     * @return array{total:int,owned:int,occupied_rentals:int,vacant_rentals:int}
     */
    public static function summaryForRt(?string $rt): array
    {
        $base = fn () => self::query()->forRt($rt);

        return [
            'total' => $base()->count(),
            'owned' => $base()->where('occupancy_type', self::OCCUPANCY_MILIK_SENDIRI)->count(),
            'occupied_rentals' => $base()->where('occupancy_type', self::OCCUPANCY_DISEWAKAN)
                ->where('rental_status', self::RENTAL_TERISI)->count(),
            'vacant_rentals' => $base()->rentedVacant()->count(),
        ];
    }
}
