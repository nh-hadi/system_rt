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
}
