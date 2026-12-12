<?php
// Self-check: resolveKuitansiBackUrl per mode/asal halaman + satu render kuitansi
require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\PortalWargaController;
use App\Models\PembayaranIuran;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

View::share('errors', new Illuminate\Support\ViewErrorBag());

$admin = User::whereIn('role', ['Super Admin', 'Super Administrator', 'Admin'])->first();
$pembayaran = PembayaranIuran::first();

if (!$admin || !$pembayaran) {
    echo "Butuh akun admin dan data pembayaran untuk diuji.\n";
    exit;
}

Auth::login($admin);
$controller = new PortalWargaController();
$resolve = new ReflectionMethod(PortalWargaController::class, 'resolveKuitansiBackUrl');
$resolve->setAccessible(true);

function makeRequest(array $query = [], array $headers = []): Request
{
    $request = Request::create('/portal-warga/kuitansi/1', 'GET', $query);
    foreach ($headers as $key => $value) {
        $request->headers->set($key, $value);
    }
    app()->instance('request', $request);

    return $request;
}

$iuranUrl = url('/iuran/show/' . $pembayaran->iuran_id);

echo '1. Mode pengurus + referer halaman iuran -> ' . $resolve->invoke($controller, makeRequest([], ['referer' => $iuranUrl]), $pembayaran) . "\n";
echo '2. Mode pengurus tanpa referer (tab baru) -> ' . $resolve->invoke($controller, makeRequest(), $pembayaran) . "\n";

session(['active_portal_mode' => 'warga']);
echo '3. Mode warga aktif tanpa referer         -> ' . $resolve->invoke($controller, makeRequest(), $pembayaran) . "\n";
session()->forget('active_portal_mode');

echo '4. Parameter ?back= eksplisit             -> ' . $resolve->invoke($controller, makeRequest(['back' => '/riwayat-kas']), $pembayaran) . "\n";
echo '5. Referer portal-warga/tagihan           -> ' . $resolve->invoke($controller, makeRequest([], ['referer' => url('/portal-warga/tagihan')]), $pembayaran) . "\n";

$request = makeRequest();
$html = $controller->kuitansi($request, $pembayaran->id)->render();
preg_match('/<a href="([^"]+)"[^>]*class="btn-back-icon"/', $html, $m);
echo '6. Render href tombol Kembali             -> ' . ($m[1] ?? '(tidak ditemukan)') . "\n";

echo "SELF-CHECK DONE\n";
