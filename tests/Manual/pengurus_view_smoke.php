<?php
// Smoke test render view pengurus (tanpa HTTP, tanpa ubah data)
require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\PengurusController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

$user = User::whereIn('role', ['Super Admin', 'Super Administrator', 'Admin'])->first();
if (!$user) {
    echo "Tidak ada akun admin untuk smoke test.\n";
    exit;
}
Auth::login($user);

// Middleware web biasanya membagikan $errors ke semua view; harness ini harus menirunya
Illuminate\Support\Facades\View::share('errors', new Illuminate\Support\ViewErrorBag());

$controller = new PengurusController();

$cases = [
    'index aktif' => fn () => $controller->index(Request::create('/pengurus', 'GET')),
    'index riwayat' => fn () => $controller->index(Request::create('/pengurus', 'GET', ['tab' => 'riwayat'])),
    'index search' => fn () => $controller->index(Request::create('/pengurus', 'GET', ['search' => 'ketua'])),
    'bagan RT 02' => fn () => $controller->bagan(Request::create('/bagan-pengurus', 'GET', ['rt' => 'RT 02'])),
    'bagan semua' => fn () => $controller->bagan(Request::create('/bagan-pengurus', 'GET', ['rt' => 'all'])),
    'create' => fn () => $controller->create(),
    'edit' => function () use ($controller) {
        $pengurus = App\Models\Pengurus::firstOrFail();

        return $controller->edit($pengurus->id);
    },
];

foreach ($cases as $label => $call) {
    try {
        $html = $call()->render();
        echo "OK   {$label} (" . strlen($html) . " bytes)\n";
    } catch (\Throwable $e) {
        echo "FAIL {$label}: " . get_class($e) . ' - ' . $e->getMessage() . "\n";
    }
}
