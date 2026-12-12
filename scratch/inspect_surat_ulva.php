<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Surat;

$s = Surat::with('warga.kartuKeluarga')->whereHas('warga', fn ($q) => $q->where('name', 'like', '%ULVA%'))->latest()->first();
if (!$s) {
    echo "Surat ULVA tidak ada.\n";
    exit;
}

echo json_encode([
    'surat_id' => $s->id,
    'type' => $s->type,
    'reason' => $s->reason,
    'gender_raw' => $s->warga?->gender,
    'religion' => $s->warga?->religion,
], JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT) . "\n";
