<?php
// Self-check ringan: normalisasi filter wilayah RT pada bagan
require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\MasterRt;
use App\Models\Pengurus;

echo "rtKey('RT 04') = " . Pengurus::rtKey('RT 04') . "\n";
echo "rtKey('04')     = " . Pengurus::rtKey('04') . "\n";
echo "rtKey('rt4')    = " . Pengurus::rtKey('rt4') . "\n";

foreach (MasterRt::orderBy('id')->get() as $rt) {
    $values = Pengurus::rtColumnValues($rt->nama_rt) ?? [];
    echo "Master {$rt->nama_rt} -> nilai kolom cocok: " . json_encode($values) . "\n";
}
