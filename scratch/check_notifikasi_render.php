<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\NotifikasiController;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

View::share('errors', new Illuminate\Support\ViewErrorBag());
Auth::login(User::whereIn('role', ['Super Admin', 'Super Administrator', 'Admin'])->first());

$controller = new NotifikasiController();
$request = Request::create('/notifikasi', 'GET');
app()->instance('request', $request);

try {
    $html = $controller->index($request)->render();
    echo "RENDER OK (" . strlen($html) . " bytes)\n";

    if (preg_match_all('/[\x{00C2}\x{00C3}\x{00E2}\x{00F0}\x{00EF}][\x{0080}-\x{00FF}\x{2018}-\x{2122}]+/u', $html, $m)) {
        echo "SISA MOJIBAKE DI HTML: " . implode(' ', array_unique($m[0])) . "\n";
    } else {
        echo "HTML BERSIH DARI MOJIBAKE\n";
    }

    // Cek chip quick reply
    foreach (['Iuran diterima', 'Minta struk ulang', 'Dana belum masuk', 'Cek status iuran'] as $label) {
        echo (str_contains($html, $label) ? "OK  " : "MISS") . " chip: {$label}\n";
    }
    echo (str_contains($html, 'fa-triangle-exclamation') ? "OK  " : "MISS") . " ikon peringatan\n";
} catch (\Throwable $e) {
    echo "RENDER FAIL: " . get_class($e) . ' - ' . $e->getMessage() . "\n";
}
