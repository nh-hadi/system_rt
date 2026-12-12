<?php
// Self-check read-only (rollback) untuk aksi aktifkan kembali pengurus OFF / Demisioner
require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\PengurusController;
use App\Models\Pengurus;
use Illuminate\Support\Facades\DB;

$controller = new PengurusController();
$slotLookup = new ReflectionMethod(PengurusController::class, 'findActiveSlotOccupant');
$slotLookup->setAccessible(true);
$wargaLookup = new ReflectionMethod(PengurusController::class, 'findActiveWargaPengurus');
$wargaLookup->setAccessible(true);

$core = Pengurus::where('status', Pengurus::STATUS_AKTIF)
    ->get()
    ->first(fn ($p) => Pengurus::corePositionKey($p->position) !== null);

if (!$core) {
    echo "Tidak ada pengurus inti aktif untuk diuji.\n";
    exit;
}

// Record aktif yang sama tidak boleh dianggap bentrok
echo "Record sendiri bukan bentrok slot: " . ($slotLookup->invoke($controller, $core->position, $core->rt, $core->id) === null ? 'YA' : 'TIDAK') . "\n";
echo "Record sendiri bukan bentrok warga: " . ($wargaLookup->invoke($controller, $core->warga_id, $core->id) === null ? 'YA' : 'TIDAK') . "\n";

DB::beginTransaction();

$core->update([
    'status' => Pengurus::STATUS_OFF,
    'exit_date' => now()->toDateString(),
    'exit_note' => 'uji restore',
]);

echo "Arsip tidak menahan slot: " . ($slotLookup->invoke($controller, $core->position, $core->rt) === null ? 'YA' : 'TIDAK') . "\n";

// Arsip boleh diaktifkan kembali karena slot sudah kosong
echo "Arsip bisa diaktifkan kembali: " . ($slotLookup->invoke($controller, $core->position, $core->rt, $core->id) === null ? 'YA' : 'TIDAK') . "\n";

$core->update(['status' => Pengurus::STATUS_AKTIF, 'exit_date' => null, 'exit_note' => null]);
echo "Status kembali AKTIF tanpa info keluar: " . ($core->fresh()->exit_date === null ? 'YA' : 'TIDAK') . "\n";

// Setelah aktif lagi, slot kembali terkunci untuk pengurus lain
$other = Pengurus::where('status', Pengurus::STATUS_AKTIF)->where('id', '!=', $core->id)->first();
if ($other) {
    $occupied = $slotLookup->invoke($controller, $core->position, $core->rt, $other->id);
    echo "Slot terkunci untuk record lain: " . ($occupied?->id === $core->id ? 'YA' : 'TIDAK') . "\n";
}

DB::rollBack();

echo "SELF-CHECK DONE\n";
