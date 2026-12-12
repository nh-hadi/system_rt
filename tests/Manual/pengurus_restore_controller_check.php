<?php
// Uji jalur controller restore() (dalam transaksi, di-rollback)
require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\PengurusController;
use App\Models\Pengurus;
use Illuminate\Support\Facades\DB;

$controller = new PengurusController();
$core = Pengurus::where('status', Pengurus::STATUS_AKTIF)
    ->get()
    ->first(fn ($p) => Pengurus::corePositionKey($p->position) !== null);

if (!$core) {
    echo "Tidak ada pengurus inti aktif untuk diuji.\n";
    exit;
}

DB::beginTransaction();

// 1. Arsipkan, lalu aktifkan kembali lewat controller
$core->update([
    'status' => Pengurus::STATUS_OFF,
    'exit_date' => now()->toDateString(),
    'exit_note' => 'uji restore controller',
]);

$response = $controller->restore($core->id);
$fresh = $core->fresh();

echo "Restore mengembalikan redirect: " . (str_contains($response->getTargetUrl(), '/pengurus') ? 'YA' : 'TIDAK') . "\n";
echo "Status jadi AKTIF: " . ($fresh->status === Pengurus::STATUS_AKTIF ? 'YA' : 'TIDAK') . "\n";
echo "Info keluar dibersihkan: " . ($fresh->exit_date === null && $fresh->exit_note === null ? 'YA' : 'TIDAK') . "\n";

// 2. Restore saat slot sudah dipakai pengurus aktif lain harus ditolak
$otherWarga = App\Models\Warga::whereNotIn('id', Pengurus::where('status', Pengurus::STATUS_AKTIF)->pluck('warga_id'))->first();

if ($otherWarga) {
    $arsip = Pengurus::create([
        'warga_id' => $otherWarga->id,
        'position' => $fresh->position,
        'rt' => $fresh->rt,
        'period_start' => 2026,
        'period_end' => 2029,
        'status' => Pengurus::STATUS_OFF,
        'exit_date' => now()->toDateString(),
    ]);

    $blocked = $controller->restore($arsip->id);
    echo "Bentrok slot ditolak: " . ($arsip->fresh()->status === Pengurus::STATUS_OFF ? 'YA' : 'TIDAK') . "\n";
    echo "Redirect bentrok ke tab riwayat: " . (str_contains($blocked->getTargetUrl(), 'tab=riwayat') ? 'YA' : 'TIDAK') . "\n";
}

DB::rollBack();

echo "SELF-CHECK DONE\n";
