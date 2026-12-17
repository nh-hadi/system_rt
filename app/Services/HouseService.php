<?php

namespace App\Services;

use App\Models\House;
use App\Models\HouseBill;
use App\Models\Iuran;
use App\Models\Tenancy;
use App\Models\Warga;
use Carbon\Carbon;
use Illuminate\Support\Facades\DB;

class HouseService
{
    /**
     * Tarif hunian: 50% untuk unit sewa yang kosong, 100% untuk unit terhuni.
     *
     * @return array{rate_percent: float, amount: float}
     */
    public function resolveRate(House $house, Iuran $iuran): array
    {
        $base = (float) ($iuran->amount ?? 0);
        $rate = $house->isVacant() && $house->isRentedOut() ? 50.0 : 100.0;

        return [
            'rate_percent' => $rate,
            'amount' => round($base * $rate / 100, 2),
        ];
    }

    /**
     * Buat unit rumah baru beserta password default dan status login awal.
     *
     * @param  array<string, mixed>  $data
     */
    public function createHouse(array $data): House
    {
        $house = new House($data);
        $house->password = House::defaultPasswordHash();
        $house->password_changed = false;

        $hasOccupant = !empty($data['owner_id']) || !empty($data['is_login_enabled']);
        $house->is_login_enabled = (bool) ($data['is_login_enabled'] ?? $hasOccupant);

        if (($data['occupancy_type'] ?? House::OCCUPANCY_MILIK_SENDIRI) === House::OCCUPANCY_DISEWAKAN
            && empty($data['rental_status'])) {
            $house->rental_status = House::RENTAL_KOSONG;
        }

        $house->save();

        return $house;
    }

    /**
     * Buat banyak unit sekaligus untuk satu blok (mis. E7 nomor 01..20).
     *
     * @return array{created:int, skipped:int}
     */
    public function generateBlock(string $rt, string $rw, string $blok, int $start, int $end, int $padding = 2): array
    {
        $created = 0;
        $skipped = 0;

        DB::transaction(function () use ($rt, $rw, $blok, $start, $end, $padding, &$created, &$skipped) {
            for ($no = $start; $no <= $end; $no++) {
                $noRumah = str_pad((string) $no, $padding, '0', STR_PAD_LEFT);
                $username = House::buildUsername($blok, $noRumah);

                if (House::where('username', $username)->exists()) {
                    $skipped++;
                    continue;
                }

                House::create([
                    'rt' => $rt,
                    'rw' => $rw,
                    'blok' => $blok,
                    'no_rumah' => $noRumah,
                    'username' => $username,
                    'password' => House::defaultPasswordHash(),
                    'password_changed' => false,
                    'occupancy_type' => House::OCCUPANCY_MILIK_SENDIRI,
                    'rental_status' => House::RENTAL_TERISI,
                    'residency_category' => House::CATEGORY_REGULER,
                    'is_login_enabled' => false,
                ]);
                $created++;
            }
        });

        return ['created' => $created, 'skipped' => $skipped];
    }

    /**
     * Tetapkan penyewa pada unit: tutup hunian lama, buka hunian baru, aktifkan login
     * dan kembalikan password ke default.
     */
    public function assignTenant(House $house, Warga $resident, string $startDate): Tenancy
    {
        return DB::transaction(function () use ($house, $resident, $startDate) {
            $this->closeActiveTenancies($house, Carbon::parse($startDate)->subDay()->toDateString());

            $tenancy = Tenancy::create([
                'house_id' => $house->id,
                'resident_id' => $resident->id,
                'start_date' => Carbon::parse($startDate)->toDateString(),
                'status' => Tenancy::STATUS_AKTIF,
            ]);

            $resident->forceFill(['status' => Warga::STATUS_AKTIF])->save();

            $house->forceFill([
                'occupancy_type' => House::OCCUPANCY_DISEWAKAN,
                'rental_status' => House::RENTAL_TERISI,
                'is_login_enabled' => true,
                'occupied_since' => Carbon::parse($startDate)->toDateString(),
                'password' => House::defaultPasswordHash(),
                'password_changed' => false,
            ])->save();

            return $tenancy;
        });
    }

    /**
     * Akhiri masa huni: warga menjadi NON-AKTIF (riwayat tagihan tetap utuh),
     * tenancy aktif ditutup, login unit dimatikan, dan tagihan periode ke depan
     * dikembalikan ke tarif 50% atas nama pemilik.
     */
    public function endTenancy(House $house, ?string $endDate = null): ?Tenancy
    {
        $endDate = Carbon::parse($endDate ?? now()->toDateString())->toDateString();

        return DB::transaction(function () use ($house, $endDate) {
            $tenancy = $house->tenancies()->active()->latest('start_date')->first();

            if ($tenancy) {
                $tenancy->forceFill([
                    'end_date' => $endDate,
                    'status' => Tenancy::STATUS_SELESAI,
                ])->save();

                $tenancy->resident?->forceFill(['status' => Warga::STATUS_NON_AKTIF])->save();
            }

            $house->forceFill([
                'rental_status' => House::RENTAL_KOSONG,
                'is_login_enabled' => false,
            ])->save();

            $this->revertFutureBillsToVacantRate($house);

            return $tenancy?->fresh();
        });
    }

    /**
     * Kembalikan tagihan periode berjalan & setelahnya ke tarif 50% atas nama pemilik.
     * Tagihan yang sudah lunas tidak diubah agar riwayat kas konsisten.
     */
    public function revertFutureBillsToVacantRate(House $house): int
    {
        $updated = 0;
        $now = now();

        $bills = $house->bills()
            ->where('status', HouseBill::STATUS_BELUM_LUNAS)
            ->future()
            ->get();

        foreach ($bills as $bill) {
            // Rumah yang disewakan menjadi kosong: seluruh tagihan berjalan & ke depan
            // kembali ke 50% dan penanggung jawabnya pindah ke pemilik.
            $base = (float) $bill->base_amount;
            $rate = 50.0;

            $bill->forceFill([
                'rate_percent' => $rate,
                'amount' => round($base * $rate / 100, 2),
                'payer_id' => $house->owner_id,
            ])->save();

            $updated++;
        }

        // Bangun baris tagihan yang belum ada untuk periode berjalan & satu bulan ke depan
        // agar perubahan tarif langsung terlihat di riwayat tagihan rumah ini.
        $this->ensureBills($house, $now->copy()->startOfMonth()->subMonth(), $now->copy()->addMonth());

        return $updated;
    }

    /**
     * Pastikan setiap program iuran aktif punya baris tagihan untuk rentang periode tertentu.
     * Idempoten: periode yang sudah ada tidak diduplikasi.
     */
    public function ensureBills(House $house, ?Carbon $from = null, ?Carbon $to = null): int
    {
        $from = ($from ?? $house->occupied_since?->copy() ?? $house->created_at?->copy() ?? now())
            ->copy()->startOfMonth();
        $to = ($to ?? now())->copy()->startOfMonth();

        if ($from->greaterThan($to)) {
            return 0;
        }

        $iurans = Iuran::where('status', 'Aktif')->get();
        if ($iurans->isEmpty()) {
            return 0;
        }

        $payerId = $house->activeTenant()?->id ?? $house->owner_id;
        $created = 0;

        for ($cursor = $from->copy(); $cursor->lessThanOrEqualTo($to); $cursor->addMonth()) {
            foreach ($iurans as $iuran) {
                $rate = $this->resolveRate($house, $iuran);

                $bill = HouseBill::firstOrCreate(
                    [
                        'house_id' => $house->id,
                        'iuran_id' => $iuran->id,
                        'period_year' => (int) $cursor->year,
                        'period_month' => (int) $cursor->month,
                    ],
                    [
                        'payer_id' => $payerId,
                        'base_amount' => (float) ($iuran->amount ?? 0),
                        'rate_percent' => $rate['rate_percent'],
                        'amount' => $rate['amount'],
                        'status' => HouseBill::STATUS_BELUM_LUNAS,
                    ]
                );

                if ($bill->wasRecentlyCreated) {
                    $created++;
                }
            }
        }

        return $created;
    }

    /**
     * Riwayat tagihan rumah dikelompokkan per tahun untuk modal Detail & Riwayat.
     *
     * @return array<int, array{year:int, bills:mixed, total:float, unpaid:float}>
     */
    public function duesHistory(House $house): array
    {
        $this->ensureBills($house);

        return $house->bills()
            ->with(['iuran', 'payer'])
            ->orderByDesc('period_year')
            ->orderByDesc('period_month')
            ->get()
            ->groupBy('period_year')
            ->map(function ($bills, $year) {
                return [
                    'year' => (int) $year,
                    'bills' => $bills,
                    'total' => (float) $bills->sum('amount'),
                    'unpaid' => (float) $bills->where('status', HouseBill::STATUS_BELUM_LUNAS)->sum('amount'),
                ];
            })
            ->values()
            ->all();
    }

    /**
     * Warga Pindah / Akhiri Sewa: status NON-AKTIF, tutup hunian, matikan login unit,
     * dan kembalikan tagihan periode ke depan ke tarif 50% atas nama pemilik.
     *
     * @return array{tenancies:int, houses:array<int,string>}
     */
    public function endResidency(Warga $resident, ?string $endDate = null): array
    {
        $endDate = Carbon::parse($endDate ?? now()->toDateString())->toDateString();
        $houseLabels = [];

        $tenancies = Tenancy::query()
            ->active()
            ->where('resident_id', $resident->id)
            ->with('house')
            ->get();

        DB::transaction(function () use ($resident, $tenancies, $endDate, &$houseLabels) {
            foreach ($tenancies as $tenancy) {
                $house = $tenancy->house;
                if (!$house) {
                    continue;
                }

                $this->endTenancy($house, $endDate);
                $houseLabels[] = $house->unit_label;
            }

            $resident->forceFill(['status' => Warga::STATUS_NON_AKTIF])->save();
        });

        return ['tenancies' => $tenancies->count(), 'houses' => $houseLabels];
    }

    /**
     * Tutup seluruh tenancy aktif pada satu unit.
     */
    private function closeActiveTenancies(House $house, string $endDate): void
    {
        $house->tenancies()->active()->get()->each(function (Tenancy $tenancy) use ($endDate) {
            $tenancy->forceFill([
                'end_date' => $endDate,
                'status' => Tenancy::STATUS_SELESAI,
            ])->save();
        });
    }
}
