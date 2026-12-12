<?php
// ponytail: self-check read-only untuk aturan slot jabatan (tanpa DB write)
require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\PengurusController;
use App\Models\Pengurus;
use Illuminate\Http\Request;

$controller = new PengurusController();
$validate = new ReflectionMethod(PengurusController::class, 'validateUniqueSlot');
$validate->setAccessible(true);
$slotMap = new ReflectionMethod(PengurusController::class, 'occupiedSlotMap');
$slotMap->setAccessible(true);

$active = Pengurus::where('status', 'Aktif')->with('warga')->get();
echo "Pengurus AKTIF: {$active->count()}\n";
echo "Slot terisi: " . json_encode($slotMap->invoke($controller), JSON_UNESCAPED_UNICODE) . "\n";

$core = $active->first(fn ($p) => Pengurus::corePositionKey($p->position));

if ($core) {
    $dup = Request::create('/pengurus/store', 'POST', [
        'warga_id' => $core->warga_id,
        'position' => $core->position,
        'rt' => $core->rt,
        'status' => 'Aktif',
    ]);
    $errors = $validate->invoke($controller, $dup);
    echo "Duplikat jabatan+RT terdeteksi: " . (isset($errors['position']) ? 'YA' : 'TIDAK') . "\n";
    echo "Duplikat warga aktif terdeteksi: " . (isset($errors['warga_id']) ? 'YA' : 'TIDAK') . "\n";

    $self = $validate->invoke($controller, $dup, $core);
    echo "Edit record sendiri bebas error: " . (empty($self) ? 'YA' : 'TIDAK') . "\n";

    $editForm = Request::create('/pengurus/update/' . $core->id, 'PUT', [
        'position' => $core->position,
        'rt' => $core->rt,
        'status' => 'Aktif',
    ]);
    echo "Edit tanpa field warga_id tetap valid: " . (empty($validate->invoke($controller, $editForm, $core)) ? 'YA' : 'TIDAK') . "\n";

    $off = Request::create('/pengurus/update', 'PUT', [
        'warga_id' => $core->warga_id,
        'position' => $core->position,
        'rt' => $core->rt,
        'status' => 'Demisioner',
    ]);
    echo "Status OFF lolos validasi slot: " . (empty($validate->invoke($controller, $off)) ? 'YA' : 'TIDAK') . "\n";

    // Uji pembukaan slot otomatis oleh status OFF (dalam transaksi, di-rollback)
    \Illuminate\Support\Facades\DB::beginTransaction();
    $core->update(['status' => 'Demisioner', 'exit_date' => now()->toDateString(), 'exit_note' => 'uji']);
    $mapAfter = $slotMap->invoke($controller);
    $key = Pengurus::corePositionKey($core->position) . '|' . Pengurus::rtKey($core->rt);
    echo "Slot terbuka setelah OFF: " . (isset($mapAfter[$key]) ? 'TIDAK' : 'YA') . "\n";
    echo "Index hanya hitung AKTIF: " . (Pengurus::where('status', 'Aktif')->count() === $active->count() - 1 ? 'YA' : 'TIDAK') . "\n";
    \Illuminate\Support\Facades\DB::rollBack();
} else {
    echo "Tidak ada pengurus inti aktif untuk diuji.\n";
}

echo "SELF-CHECK DONE\n";
