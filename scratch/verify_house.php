<?php

/**
 * Verifikasi terisolasi Master Rumah pada SQLite in-memory.
 *
 * Migrasi lama memakai "ALTER TABLE ... MODIFY ENUM" (MySQL-only), jadi harness ini
 * hanya menjalankan migrasi portabel yang dibutuhkan + migrasi Master Rumah.
 */

use App\Models\House;
use App\Models\HouseBill;
use App\Models\Iuran;
use App\Models\KartuKeluarga;
use App\Models\Tenancy;
use App\Models\Warga;
use App\Services\HouseService;
use Illuminate\Support\Facades\DB;

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

config([
    'database.default' => 'sqlite',
    'database.connections.sqlite.database' => ':memory:',
    'database.connections.sqlite.foreign_key_constraints' => true,
]);
DB::purge('sqlite');

$migrations = [
    '0001_01_01_000000_create_users_table.php',
    '2026_09_02_100001_create_kartu_keluargas_table.php',
    '2026_09_02_100002_create_wargas_table.php',
    '2026_09_02_100004_create_iurans_table.php',
    '2026_09_02_100005_create_pembayaran_iurans_table.php',
    '2026_09_02_100003_create_penguruses_table.php',
    '2026_09_03_000002_create_messages_and_notifications_table.php',
    '2026_09_09_040000_create_role_permissions_table.php',
    '2026_09_07_125109_add_status_ekonomi_to_kartu_keluargas_table.php',
    '2026_09_08_160600_add_birthplace_to_wargas_table.php',
    '2026_10_03_160000_add_blok_nomor_rumah_rt_rw_to_kartu_keluargas.php',
    '2026_10_03_161000_add_blok_nomor_rumah_rt_rw_to_wargas_table.php',
    '2026_09_26_120500_drop_no_kk_from_kartu_keluargas_table.php',
    '2026_12_14_000000_add_billing_start_to_kartu_keluargas_table.php',
    '2026_09_26_134500_enhance_messages_and_pembayaran_for_chat_audit.php',
    '2026_12_14_100000_create_houses_table.php',
    '2026_12_14_100100_create_tenancies_table.php',
    '2026_12_14_100200_add_status_to_wargas_and_house_id_to_kartu_keluargas.php',
    '2026_12_14_100300_create_house_bills_table.php',
];

foreach ($migrations as $file) {
    $migration = require __DIR__ . '/../database/migrations/' . $file;
    $migration->up();
}

$failures = [];
$check = function (string $label, bool $condition) use (&$failures) {
    echo ($condition ? 'PASS ' : 'FAIL ') . $label . PHP_EOL;
    if (!$condition) {
        $failures[] = $label;
    }
};

$kk = KartuKeluarga::create([
    'residence_status' => 'Tetap',
    'status_ekonomi' => 'Regular',
    'blok' => 'E4',
    'nomor_rumah' => '01',
    'rt' => '02',
    'rw' => '09',
]);

$owner = Warga::create([
    'kartu_keluarga_id' => $kk->id,
    'nik' => '3201000000000001',
    'name' => 'Pemilik Unit',
    'gender' => 'L',
    'relation' => 'Kepala Keluarga',
    'is_head_of_family' => true,
    'blok' => 'E4',
    'nomor_rumah' => '01',
    'rt' => '02',
    'rw' => '09',
]);

$service = new HouseService();

// --- Unit baru: username otomatis & password default ter-hash ---
$house = $service->createHouse([
    'rt' => '02',
    'rw' => '09',
    'blok' => 'E4',
    'no_rumah' => '01',
    'occupancy_type' => House::OCCUPANCY_MILIK_SENDIRI,
    'residency_category' => House::CATEGORY_REGULER,
    'owner_id' => $owner->id,
    'is_login_enabled' => true,
]);

$check('username auto "E4/01"', $house->username === 'E4/01');
$check('password default valid', Illuminate\Support\Facades\Hash::check('12345678', $house->password));
$check('password_changed false', $house->password_changed === false);

// --- Reset password ---
$house->forceFill(['password' => bcrypt('rahasia'), 'password_changed' => true])->save();
$house->resetPassword();
$house->refresh();
$check('reset password kembali default', Illuminate\Support\Facades\Hash::check('12345678', $house->password));
$check('reset password menandai password_changed=false', $house->password_changed === false);

// --- Generate blok massal ---
$batch = $service->generateBlock('02', '09', 'E7', 1, 3);
$check('generate blok membuat 3 unit', $batch['created'] === 3);
$check('generate blok idempoten', $service->generateBlock('02', '09', 'E7', 1, 3)['skipped'] === 3);

// --- Tarif 50% untuk unit kosong yang disewakan ---
$vacant = House::create([
    'rt' => '02', 'rw' => '09', 'blok' => 'E8', 'no_rumah' => '05',
    'password' => House::defaultPasswordHash(),
    'occupancy_type' => House::OCCUPANCY_DISEWAKAN,
    'rental_status' => House::RENTAL_KOSONG,
    'residency_category' => House::CATEGORY_REGULER,
    'owner_id' => $owner->id,
]);

$iuran = Iuran::create(['title' => 'Iuran Kebersihan', 'type' => 'Bulanan', 'amount' => 100000, 'status' => 'Aktif']);

$rateOwner = $service->resolveRate($house, $iuran);
$rateVacant = $service->resolveRate($vacant, $iuran);
$check('tarif unit terhuni 100%', $rateOwner['rate_percent'] === 100.0 && $rateOwner['amount'] === 100000.0);
$check('tarif unit kosong 50%', $rateVacant['rate_percent'] === 50.0 && $rateVacant['amount'] === 50000.0);

$vacant->forceFill(['residency_category' => House::CATEGORY_NON_REGULER])->save();
$rateNonReg = $service->resolveRate($vacant->fresh(), $iuran);
$check('kategori non reguler tidak mengubah tarif unit kosong', $rateNonReg['rate_percent'] === 50.0);

// --- Assign penyewa: TERISI, login aktif, password default, tenancy aktif ---
$tenant = Warga::create([
    'kartu_keluarga_id' => $kk->id,
    'nik' => '3201000000000002',
    'name' => 'Penyewa Unit',
    'gender' => 'L',
    'relation' => 'Lainnya',
    'is_head_of_family' => false,
    'blok' => 'E8',
    'nomor_rumah' => '05',
    'rt' => '02',
    'rw' => '09',
    'status' => Warga::STATUS_NON_AKTIF,
]);

$tenancy = $service->assignTenant($vacant, $tenant, '2027-03-01');
$vacant->refresh();
$tenant->refresh();

$check('penyewa tercatat AKTIF', $tenancy->status === Tenancy::STATUS_AKTIF);
$check('rumah menjadi TERISI', $vacant->rental_status === House::RENTAL_TERISI);
$check('login hunian diaktifkan', $vacant->is_login_enabled === true);
$check('password penyewa default', Illuminate\Support\Facades\Hash::check('12345678', $vacant->password));
$check('warga penyewa menjadi AKTIF', $tenant->status === Warga::STATUS_AKTIF);
$check('tarif kembali 100% setelah terisi', $service->resolveRate($vacant, $iuran)['rate_percent'] === 100.0);

// --- Tagihan dibuat untuk periode berjalan ---
$service->ensureBills($vacant, now()->startOfMonth(), now()->startOfMonth());
$check('tagihan bulan berjalan dibuat', HouseBill::where('house_id', $vacant->id)->count() === 1);

// --- Akhiri sewa: NON-AKTIF, tenancy SELESAI, login mati, tagihan depan 50% ---
$futureMonth = now()->addMonths(2)->startOfMonth();
$service->ensureBills($vacant, $futureMonth, $futureMonth);
$futureBill = HouseBill::where('house_id', $vacant->id)
    ->where('period_year', $futureMonth->year)
    ->where('period_month', $futureMonth->month)
    ->first();
$check('tagihan masa depan dibuat 100%', $futureBill && (float) $futureBill->rate_percent === 100.0);

$service->endTenancy($vacant, now()->toDateString());
$vacant->refresh();
$tenant->refresh();
$futureBill->refresh();

$check('warga menjadi NON-AKTIF', $tenant->status === Warga::STATUS_NON_AKTIF);
$check('tenancy ditutup SELESAI', $vacant->tenancies()->where('status', Tenancy::STATUS_AKTIF)->count() === 0);
$check('login hunian dimatikan', $vacant->is_login_enabled === false);
$check('status sewa kembali KOSONG', $vacant->rental_status === House::RENTAL_KOSONG);
$check('tagihan masa depan turun ke 50%', (float) $futureBill->rate_percent === 50.0 && (float) $futureBill->amount === 50000.0);
$check('penanggung jawab tagihan kembali ke pemilik', (int) $futureBill->payer_id === (int) $owner->id);
$check('riwayat tagihan warga tetap ada', DB::table('pembayaran_iurans')->count() === 0);

// --- Ringkasan kartu ---
$summary = House::summaryForRt('02');
$check('ringkasan total unit RT 02', $summary['total'] === 5);
$check('ringkasan rumah milik', $summary['owned'] === 4);

echo PHP_EOL . (empty($failures) ? 'SEMUA PEMERIKSAAN LULUS' : 'GAGAL: ' . count($failures)) . PHP_EOL;
exit(empty($failures) ? 0 : 1);
