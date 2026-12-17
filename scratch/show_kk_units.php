<?php

/**
 * Tampilkan sebaran blok/nomor rumah dari data KK untuk memetakan ke Master Rumah.
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$rows = Illuminate\Support\Facades\DB::table('kartu_keluargas')
    ->select('id', 'blok', 'nomor_rumah', 'rt', 'rw', 'status_ekonomi')
    ->orderBy('id')
    ->get();

foreach ($rows as $row) {
    printf(
        "%d | blok=%-5s | no=%-5s | rt=%-4s | rw=%-4s | %s\n",
        $row->id,
        $row->blok ?? '-',
        $row->nomor_rumah ?? '-',
        $row->rt ?? '-',
        $row->rw ?? '-',
        $row->status_ekonomi
    );
}

echo "\nTotal KK: " . $rows->count() . PHP_EOL;
echo 'Rumah terdaftar: ' . App\Models\House::count() . PHP_EOL;
