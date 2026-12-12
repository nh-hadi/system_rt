<?php
require dirname(__DIR__) . '/vendor/autoload.php';
$app = require dirname(__DIR__) . '/bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\Surat;
use App\Models\User;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\View;

View::share('errors', new Illuminate\Support\ViewErrorBag());
Auth::login(User::whereIn('role', ['Super Admin', 'Administrator', 'Admin'])->first());

$surat = Surat::with('warga.kartuKeluarga')->findOrFail(12);
$html = view('surat.print', compact('surat'))->render();

file_put_contents(__DIR__ . '/surat_print_dump.html', $html);

foreach (['alamat-text', 'pembuka'] as $cls) {
    if (preg_match('/<' . ($cls === 'pembuka' ? 'p' : 'td') . '[^>]*class="' . $cls . '"[^>]*>(.*?)<\/' . ($cls === 'pembuka' ? 'p' : 'td') . '>/s', $html, $m)) {
        echo "[$cls] " . preg_replace('/\s+/', ' ', strip_tags($m[1])) . "\n";
    }
}
echo "DUMP: scratch/surat_print_dump.html\n";
