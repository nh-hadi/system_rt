<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
class KartuKeluarga extends Model
{
    use HasFactory;

    protected $table = 'kartu_keluargas';

    protected $fillable = [
        'house_id',
        'residence_status',
        'billing_start_date',
        'status_ekonomi',
        'house_number',
        'blok',
        'nomor_rumah',
        'rt',
        'rw',
        'address',
        'rt_rw',
    ];

    /**
     * Boot model untuk sinkronisasi otomatis house_number dan rt_rw
     */
    protected static function booted(): void
    {
        static::saving(function (self $kk) {
            // Bersihkan kolom blok agar langsung murni (misal: E1, E13)
            if (!empty($kk->blok)) {
                $kk->blok = preg_replace('/^Blok\s+/i', '', trim($kk->blok));
                if (strtolower($kk->blok) === 'no' || strtolower($kk->blok) === 'nomor') {
                    $kk->blok = null;
                }
            }

            // Bersihkan nomor_rumah agar angka murni (misal: 10, 35)
            if (!empty($kk->nomor_rumah)) {
                $kk->nomor_rumah = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($kk->nomor_rumah));
                if (empty($kk->nomor_rumah) || strtolower($kk->nomor_rumah) === 'no' || strtolower($kk->nomor_rumah) === 'no.') {
                    $kk->nomor_rumah = null;
                }
            }

            // Bersihkan RT agar angka murni (misal: 02, 05)
            if (!empty($kk->rt)) {
                $digits = preg_replace('/\D/', '', $kk->rt);
                $kk->rt = !empty($digits) ? str_pad($digits, 2, '0', STR_PAD_LEFT) : null;
            }

            // Bersihkan RW agar angka murni (misal: 09)
            if (!empty($kk->rw)) {
                $digits = preg_replace('/\D/', '', $kk->rw);
                $kk->rw = !empty($digits) ? str_pad($digits, 2, '0', STR_PAD_LEFT) : null;
            }

            // 1. Sinkronisasi Blok & Nomor Rumah <-> house_number
            if (!empty($kk->blok) || !empty($kk->nomor_rumah)) {
                $b = trim($kk->blok ?? '');
                $nr = trim($kk->nomor_rumah ?? '');
                $kk->house_number = trim(($b ? $b . ' ' : '') . ($nr ? 'No. ' . $nr : ''));
            } elseif (!empty($kk->house_number)) {
                if (preg_match('/^(?:no\.?|nomor)\s*([0-9A-Za-z\.\/\-]+)$/i', $kk->house_number, $m)) {
                    $kk->blok = null;
                    $kk->nomor_rumah = trim($m[1]);
                } elseif (preg_match('/^(?:blok\s+)?([A-Za-z0-9\/\-]+)\s*(?:,\s*)?(?:no\.?|nomor|\s)\s*([0-9A-Za-z\.\/\-]+)?$/i', $kk->house_number, $matches)) {
                    $b = preg_replace('/^Blok\s+/i', '', trim($matches[1] ?? ''));
                    $kk->blok = (strtolower($b) === 'no' || strtolower($b) === 'nomor') ? null : $b;
                    if (!empty($matches[2])) {
                        $kk->nomor_rumah = preg_replace('/^(?:no\.?|nomor)\s*/i', '', trim($matches[2]));
                    }
                }
            }

            // 2. Sinkronisasi RT & RW <-> rt_rw
            $rtVal = !empty($kk->rt) ? 'RT ' . $kk->rt : 'RT 02';
            $rwVal = !empty($kk->rw) ? 'RW ' . $kk->rw : 'RW 09';
            $kk->rt_rw = "{$rtVal} / {$rwVal}";
        });
    }

    /**
     * Casts atribut model
     */
    protected function casts(): array
    {
        return [
            'billing_start_date' => 'date',
        ];
    }

    /**
     * Bulan pertama kewajiban iuran keluarga ini.
     * Null berarti belum diatur pengurus sehingga mengikuti awal program iuran.
     */
    public function billingStart(): ?\Carbon\Carbon
    {
        return $this->billing_start_date?->copy()->startOfMonth();
    }

    /**
     * Apakah keluarga ini sudah wajib membayar iuran pada bulan & tahun tertentu.
     */
    public function isBilledFrom(int $year, int $month): bool
    {
        $start = $this->billingStart();
        if (!$start) {
            return true;
        }

        return ($year > (int) $start->year)
            || ($year === (int) $start->year && $month >= (int) $start->month);
    }

    /**
     * Label periode mulai tagihan siap tampil (contoh: "Maret 2021").
     */
    public function getBillingStartLabelAttribute(): ?string
    {
        $start = $this->billingStart();

        return $start?->locale('id')->translatedFormat('F Y');
    }

    /**
     * Relasi ke seluruh anggota keluarga dalam KK ini
     */
    public function wargas(): HasMany
    {
        return $this->hasMany(Warga::class, 'kartu_keluarga_id');
    }

    /**
     * Rumah utama KK ini pada Master Rumah.
     */
    public function house(): BelongsTo
    {
        return $this->belongsTo(House::class, 'house_id');
    }

    /**
     * Relasi khusus mendapatkan Kepala Keluarga
     */
    public function kepalaKeluarga(): HasOne
    {
        return $this->hasOne(Warga::class, 'kartu_keluarga_id')->where('is_head_of_family', true);
    }

    /**
     * Relasi ke riwayat pembayaran iuran KK
     */
    public function pembayaranIurans(): HasMany
    {
        return $this->hasMany(PembayaranIuran::class, 'kartu_keluarga_id');
    }

    /**
     * Alamat domisili satu baris siap cetak:
     * "Cluster Orchid E, Blok E4 No. 10, RT 02 / RW 09".
     *
     * Nama cluster diambil dari kolom address tanpa pengulangan blok di belakangnya;
     * bila belum memuat huruf blok, huruf blok dipakai sebagai penutup nama cluster.
     */
    public function alamatLengkap(?string $rt = null, ?string $rw = null): string
    {
        $cluster = trim((string) preg_replace('/\s+/', ' ', (string) ($this->address ?? '')));
        $blok = $this->parsed_blok;
        $nomor = $this->parsed_nomor_rumah;

        if ($blok !== '-') {
            $cluster = trim((string) preg_replace(
                '/[\s,]*\b' . preg_quote($blok, '/') . '\b$/i',
                '',
                $cluster
            ));
        }
        if ($cluster === '') {
            $cluster = 'Cluster Orchid';
        }

        $blokLetter = $blok !== '-' && preg_match('/^[A-Za-z]+/', $blok, $m) ? $m[0] : '';
        if ($blokLetter !== '' && !preg_match('/\b' . preg_quote($blokLetter, '/') . '$/i', $cluster)) {
            $cluster = trim($cluster . ' ' . $blokLetter);
        }

        $parts = [$cluster];
        if ($blok !== '-') {
            $parts[] = 'Blok ' . $blok . ($nomor !== '-' ? ' No. ' . $nomor : '');
        } elseif ($nomor !== '-') {
            $parts[] = 'No. ' . $nomor;
        }

        $rtVal = trim((string) ($rt ?? $this->rt ?? ''));
        $rwVal = trim((string) ($rw ?? $this->rw ?? ''));
        if ($rtVal !== '') {
            $parts[] = 'RT ' . $rtVal . ($rwVal !== '' ? ' / RW ' . $rwVal : '');
        }

        return implode(', ', array_filter($parts, fn ($p) => trim((string) $p) !== ''));
    }

    /**
     * Ekstrak nama blok murni (misal: "E4", "E6", "E3b")
     */
    public function getParsedBlokAttribute(): string
    {
        $blokRaw = trim((string) ($this->blok ?? ($this->kepalaKeluarga?->blok ?? '')));
        if ($blokRaw !== '') {
            $clean = preg_replace('/^Blok\s+/i', '', $blokRaw);
            if ($clean !== '' && !in_array(strtolower($clean), ['no', 'no.', 'nomor'], true)) {
                return $clean;
            }
        }

        $house = trim((string) ($this->house_number ?? ''));
        if ($house !== '') {
            $cleaned = preg_replace('/\s*(?:no\.?|nomor).*$/i', '', $house);
            $cleaned = preg_replace('/^Blok\s+/i', '', trim((string) $cleaned));
            $parts = preg_split('/[\s\/\-]+/', trim((string) $cleaned));
            $first = trim((string) ($parts[0] ?? ''));
            if ($first !== '' && !in_array(strtolower($first), ['no', 'no.', 'nomor'], true)) {
                return $first;
            }
        }

        return '-';
    }

    /**
     * Ekstrak nomor rumah murni tanpa prefix "No." (misal: "01", atau "-" jika kosong)
     */
    public function getParsedNomorRumahAttribute(): string
    {
        $nrRaw = trim((string) ($this->nomor_rumah ?? ($this->kepalaKeluarga?->nomor_rumah ?? '')));
        if ($nrRaw !== '') {
            $clean = trim((string) preg_replace('/^(?:no\.?|nomor)\s*/i', '', $nrRaw));
            if ($clean !== '' && !in_array(strtolower($clean), ['no', 'no.', 'nomor'], true)) {
                return $clean;
            }
        }

        $house = trim((string) ($this->house_number ?? ''));
        if ($house !== '') {
            if (preg_match('/(?:no\.?|nomor)\s*([0-9A-Za-z\.\/\-]+)/i', $house, $mNr)) {
                $clean = trim($mNr[1]);
                if ($clean !== '' && !in_array(strtolower($clean), ['no', 'no.', 'nomor'], true)) {
                    return $clean;
                }
            } elseif (preg_match('/[\/\s\-]+([0-9]+[A-Za-z]?)$/i', $house, $mNr)) {
                return trim($mNr[1]);
            }
        }

        return '-';
    }
}
