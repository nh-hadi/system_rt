<?php
// Uji store(): pengurus/admin membuat surat -> langsung terbit + redirect ke print (di-rollback)
require dirname(__DIR__, 2) . '/vendor/autoload.php';
$app = require dirname(__DIR__, 2) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Http\Controllers\SuratController;
use App\Models\Surat;
use App\Models\User;
use App\Models\Warga;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

View::share('errors', new Illuminate\Support\ViewErrorBag());

$admin = User::whereIn('role', ['Super Admin', 'Super Administrator', 'Admin'])->first();
$warga = Warga::first();
if (!$admin || !$warga) {
    echo "Butuh akun admin dan data warga.\n";
    exit;
}
Auth::login($admin);
session()->forget('active_portal_mode');

$controller = new SuratController();

DB::beginTransaction();

$request = Request::create('/surat/store', 'POST', [
    'warga_id' => $warga->id,
    'type' => 'Surat Keterangan Usaha',
    'custom_type' => '',
    'date' => now()->toDateString(),
    'reason' => 'Uji penerbitan langsung',
]);
$request->headers->set('referer', url('/surat/create'));
app()->instance('request', $request);

$response = $controller->store($request);
$surat = Surat::where('warga_id', $warga->id)->where('reason', 'Uji penerbitan langsung')->first();

echo 'Status surat: ' . ($surat?->status ?? '-') . "\n";
echo 'Nomor surat: ' . ($surat?->letter_number ?? '-') . "\n";
echo 'Redirect ke halaman cetak: ' . (str_contains($response->getTargetUrl(), '/surat/print/') ? 'YA' : 'TIDAK') . "\n";
echo 'URL: ' . $response->getTargetUrl() . "\n";

DB::rollBack();

// Render halaman cetak untuk surat yang sudah ada
$existing = Surat::with('warga.kartuKeluarga')->whereNotNull('letter_number')->first();
if ($existing) {
    $html = view('surat.print', ['surat' => $existing])->render();
    echo 'Render cetak surat #' . $existing->id . ': OK (' . strlen($html) . " bytes)\n";
}

echo "SELF-CHECK DONE\n";
