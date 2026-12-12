<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\KartuKeluarga;

foreach (KartuKeluarga::take(5)->get() as $kk) {
    echo json_encode([
        'id' => $kk->id,
        'address' => $kk->address,
        'house_number' => $kk->house_number,
        'rt' => $kk->rt ?? null,
        'rw' => $kk->rw ?? null,
    ], JSON_UNESCAPED_UNICODE) . "\n";
}
