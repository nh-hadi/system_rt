<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Surat;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

View::share('errors', new Illuminate\Support\ViewErrorBag());
Auth::login(User::whereIn('role', ['Super Admin', 'Super Administrator', 'Admin'])->first());

$fail = 0;
foreach (Surat::with('warga.kartuKeluarga')->get() as $surat) {
    try {
        $html = view('surat.print', compact('surat'))->render();
    } catch (\Throwable $e) {
        echo "FAIL surat #{$surat->id}: {$e->getMessage()}\n";
        $fail++;
        continue;
    }

    preg_match('/class="alamat-text">(.*?)<\/td>/s', $html, $a);
    preg_match('/class="pembuka">(.*?)<\/p>/s', $html, $p);
    $alamat = preg_replace('/\s+/', ' ', trim(str_replace('<br>', ' | ', $a[1] ?? '')));
    $pembuka = preg_replace('/\s+/', ' ', trim(strip_tags($p[1] ?? '')));

    echo "#{$surat->id} [{$surat->type}]\n";
    echo "   alamat : {$alamat}\n";
    echo "   pembuka: {$pembuka}\n";

    // Deteksi blok ganda (mis. "Cluster Orchid E1a Blok E1a")
    if (preg_match('/\bBlok\s+(\S+)/i', $alamat, $m) && str_contains(strtolower($alamat), strtolower($m[1])) && preg_match('/\b' . preg_quote($m[1], '/') . '\b.*Blok\s+' . preg_quote($m[1], '/') . '\b/i', $alamat)) {
        echo "   WARNING: blok ganda terdeteksi\n";
        $fail++;
    }
}

echo $fail === 0 ? "ALL OK\n" : "ADA {$fail} MASALAH\n";
