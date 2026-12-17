<?php

namespace App\Console\Commands;

use App\Models\House;
use App\Models\KartuKeluarga;
use App\Models\Warga;
use App\Services\HouseService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;

class ImportRumahFromKk extends Command
{
    protected $signature = 'rumah:import-from-kk
                            {--dry-run : Tampilkan rencana tanpa menyimpan}
                            {--filled-only : Hanya KK yang sudah punya nomor rumah}';

    protected $description = 'Migrasikan data KK lama menjadi unit Master Rumah beserta pemilik & rumah utamanya';

    public function handle(HouseService $houses): int
    {
        $dryRun = (bool) $this->option('dry-run');
        $filledOnly = (bool) $this->option('filled-only');

        $query = KartuKeluarga::query()
            ->with(['kepalaKeluarga', 'wargas'])
            ->orderBy('id');

        if ($filledOnly) {
            $query->whereNotNull('nomor_rumah');
        }

        $kks = $query->get();
        $created = 0;
        $linked = 0;
        $skipped = 0;

        $this->info("Memproses {$kks->count()} Kartu Keluarga...");

        foreach ($kks as $kk) {
            $blok = trim((string) preg_replace('/^Blok\s+/i', '', (string) $kk->blok));
            $noRumah = trim((string) preg_replace('/^(?:no\.?|nomor)\s*/i', '', (string) $kk->nomor_rumah));

            if ($blok === '' || $noRumah === '') {
                $this->line("  SKIP KK #{$kk->id}: blok/nomor rumah belum lengkap ({$blok}/{$noRumah})");
                $skipped++;
                continue;
            }

            $username = House::buildUsername($blok, $noRumah);

            if (House::where('username', $username)->exists()) {
                $skipped++;
                continue;
            }

            $owner = $kk->kepalaKeluarga ?? $kk->wargas->first();

            if ($dryRun) {
                $this->line("  PLAN {$username} (RT {$kk->rt}) pemilik=" . ($owner?->name ?? '-'));
                $created++;
                continue;
            }

            DB::transaction(function () use ($kk, $blok, $noRumah, $owner, $houses, &$created, &$linked) {
                $house = $houses->createHouse([
                    'rt' => $kk->rt,
                    'rw' => $kk->rw ?: '09',
                    'blok' => $blok,
                    'no_rumah' => $noRumah,
                    'owner_id' => $owner?->id,
                    'occupancy_type' => $kk->residence_status === 'Kontrak'
                        ? House::OCCUPANCY_DISEWAKAN
                        : House::OCCUPANCY_MILIK_SENDIRI,
                    'rental_status' => House::RENTAL_TERISI,
                    'residency_category' => $kk->status_ekonomi === 'Non Reguler'
                        ? House::CATEGORY_NON_REGULER
                        : House::CATEGORY_REGULER,
                    'is_primary_home' => true,
                    'is_login_enabled' => true,
                    'occupied_since' => $kk->billing_start_date?->toDateString()
                        ?? $kk->created_at?->toDateString(),
                ]);

                $kk->forceFill([
                    'house_id' => $house->id,
                    'blok' => $blok,
                    'nomor_rumah' => $noRumah,
                ])->save();

                $created++;
                $linked++;
            });
        }

        $this->newLine();
        $this->info(($dryRun ? '[DRY RUN] ' : '') . "Dibuat: {$created} | KK terhubung: {$linked} | Dilewati: {$skipped}");
        $this->info('Total unit Master Rumah: ' . House::count());

        return self::SUCCESS;
    }
}
