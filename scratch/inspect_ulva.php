<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Warga;

$w = Warga::with('kartuKeluarga')->where('name', 'like', '%ULVA%')->first();
if (!$w) {
    echo "Warga ULVA tidak ditemukan.\n";
    exit;
}

$kk = $w->kartuKeluarga;
echo json_encode([
    'name' => $w->name,
    'blok' => $w->blok ?? null,
    'nomor_rumah' => $w->nomor_rumah ?? null,
    'kk_address' => $kk?->address,
    'kk_house_number' => $kk?->house_number,
    'kk_rt_rw' => $kk?->rt_rw,
    'kk_rt' => $kk?->rt,
    'kk_rw' => $kk?->rw,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
