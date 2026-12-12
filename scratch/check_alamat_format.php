<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\KartuKeluarga;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

View::share('errors', new Illuminate\Support\ViewErrorBag());
Auth::login(User::whereIn('role', ['Super Admin', 'Super Administrator', 'Admin'])->first());

foreach (KartuKeluarga::take(6)->get() as $kk) {
    echo "#{$kk->id} -> " . $kk->alamatLengkap() . "\n";
}

$controller = new App\Http\Controllers\SuratController();
$request = Illuminate\Http\Request::create('/surat/create', 'GET');
app()->instance('request', $request);

try {
    $html = $controller->create($request)->render();
    preg_match('/data-alamat="([^"]*)"/', $html, $m);
    echo "Preview form create (opsi pertama): " . ($m[1] ?? '(tidak ada)') . "\n";
    echo "CREATE VIEW OK (" . strlen($html) . " bytes)\n";
} catch (\Throwable $e) {
    echo "CREATE VIEW FAIL: " . $e->getMessage() . "\n";
}
