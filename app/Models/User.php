<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Database\Factories\UserFactory;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;

class User extends Authenticatable
{
    /** @use HasFactory<UserFactory> */
    use HasApiTokens, HasFactory, Notifiable;

    protected $fillable = [
        'name',
        'email',
        'phone',
        'nik',
        'house_number',
        'blok',
        'nomor_rumah',
        'rt',
        'rw',
        'password',
        'role',
        'status',
        'warga_id',
        'last_login_at',
        'last_login_ip',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'last_login_at' => 'datetime',
        ];
    }

    /**
     * Booted hook untuk normalisasi otomatis blok, nomor_rumah, rt, dan rw
     */
    protected static function booted(): void
    {
        static::saving(function (self $u) {
            if (!empty($u->blok)) {
                $u->blok = preg_replace('/^Blok\s+/i', '', trim($u->blok));
                if (strtolower($u->blok) === 'no' || strtolower($u->blok) === 'nomor') {
                    $u->blok = null;
                }
            }
            if (!empty($u->nomor_rumah)) {
                $u->nomor_rumah = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($u->nomor_rumah));
                if (empty($u->nomor_rumah) || strtolower($u->nomor_rumah) === 'no' || strtolower($u->nomor_rumah) === 'no.') {
                    $u->nomor_rumah = null;
                }
            }
            if (!empty($u->rt)) {
                $digits = preg_replace('/\D/', '', $u->rt);
                $u->rt = !empty($digits) ? str_pad($digits, 2, '0', STR_PAD_LEFT) : null;
            }
            if (!empty($u->rw)) {
                $digits = preg_replace('/\D/', '', $u->rw);
                $u->rw = !empty($digits) ? str_pad($digits, 2, '0', STR_PAD_LEFT) : null;
            }

            // Sinkronisasi otomatis house_number
            if (!empty($u->blok) || !empty($u->nomor_rumah)) {
                $b = trim($u->blok ?? '');
                $nr = trim($u->nomor_rumah ?? '');
                $u->house_number = trim(($b ? $b . ' ' : '') . ($nr ? 'No. ' . $nr : ''));
            }
        });
    }

    /**
     * Check if user is an Administrator (Super Admin)
     */
    public function isAdmin(): bool
    {
        $role = strtolower(trim((string)($this->role ?? '')));
        return in_array($role, ['admin', 'super admin']);
    }

    /**
     * Check if user is RT official / Pengurus
     */
    public function isPengurus(): bool
    {
        $role = strtolower(trim((string)($this->role ?? '')));
        $pengurusRoles = ['admin', 'super admin', 'ketua rt', 'sekretaris', 'bendahara', 'pengurus', 'seksi keamanan'];
        return in_array($role, $pengurusRoles, true);
    }

    /**
     * Check if user is Warga
     */
    public function isWarga(): bool
    {
        return strcasecmp(trim((string)($this->role ?? '')), 'warga') === 0;
    }

    /**
     * Check if user has permission to access a specific system menu
     */
    public function canAccessMenu(string $menuKey): bool
    {
        if ($this->isAdmin()) {
            return true;
        }

        // Jika user sedang aktif dalam Mode Warga, gunakan aturan hak akses role 'Warga' yang diatur oleh Admin
        $effectiveRole = (session('active_portal_mode') === 'warga' && !$this->isWarga()) ? 'Warga' : $this->role;

        return RolePermission::canRoleAccess($effectiveRole, $menuKey);
    }

    /**
     * Relation to Warga
     */
    public function warga()
    {
        return $this->belongsTo(Warga::class, 'warga_id');
    }

    /**
     * Relation to Login Activities Audit Log
     */
    public function loginActivities()
    {
        return $this->hasMany(LoginActivity::class);
    }

    /**
     * Relation to Messages Sent
     */
    public function sentMessages()
    {
        return $this->hasMany(Message::class, 'sender_id');
    }

    /**
     * Relation to Messages Received
     */
    public function receivedMessages()
    {
        return $this->hasMany(Message::class, 'recipient_id');
    }

    /**
     * Accessor NIK (otomatis ambil dari tabel wargas jika di tabel users sudah dipindahkan/null)
     */
    public function getNikAttribute($value)
    {
        return $value ?: $this->warga?->nik;
    }

    /**
     * Accessor No Rumah / Blok (otomatis ambil dari tabel KK warga jika di tabel users sudah dipindahkan/null)
     */
    public function getHouseNumberAttribute($value)
    {
        return $value ?: $this->warga?->kartuKeluarga?->house_number;
    }

    /**
     * Accessor Phone (otomatis ambil dari tabel wargas jika di tabel users sudah dipindahkan/null)
     */
    public function getPhoneAttribute($value)
    {
        return $value ?: $this->warga?->phone;
    }

    /**
     * Accessor WA Number untuk wa.me URL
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
     * Accessor Formatted Phone dengan kode +62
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
     * Accessor Formatted Domisili (Blok, No. Rumah, RT, RW bersih tanpa duplikasi)
     */
    public function getFormattedDomisiliAttribute(): string
    {
        $blok = trim((string)($this->blok ?? ''));
        $no = trim((string)($this->nomor_rumah ?? ''));
        $house = trim((string)($this->house_number ?? ''));
        $rt = trim((string)($this->rt ?? ''));
        $rw = trim((string)($this->rw ?? ''));

        // Normalisasi RT
        if (!empty($rt)) {
            $rt = preg_match('/^RT/i', $rt) ? $rt : 'RT ' . str_pad(preg_replace('/\D/', '', $rt), 2, '0', STR_PAD_LEFT);
        } else {
            $rt = 'RT 02';
        }

        // Normalisasi RW
        if (!empty($rw)) {
            $rw = preg_match('/^RW/i', $rw) ? $rw : 'RW ' . str_pad(preg_replace('/\D/', '', $rw), 2, '0', STR_PAD_LEFT);
        } else {
            $rw = 'RW 09';
        }

        $rtRw = "{$rt} / {$rw}";

        if (!empty($blok) || !empty($no)) {
            $parts = [];
            if (!empty($blok)) $parts[] = $blok;
            if (!empty($no)) $parts[] = 'No. ' . preg_replace('/^(?:no\.?|nomor)\s*/i', '', $no);
            return implode(' ', $parts) . " ({$rtRw})";
        }

        if (empty($house) || $house === '-') {
            return $rtRw;
        }

        return "{$house} ({$rtRw})";
    }
}

