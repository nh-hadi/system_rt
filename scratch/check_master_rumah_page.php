<?php

/**
 * Render halaman Master Rumah & Data Warga sebagai admin untuk memastikan tidak 500.
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$admin = App\Models\User::whereIn('role', ['Admin', 'Super Admin'])->first();
if (!$admin) {
    echo "Tidak ada akun Admin untuk pengujian.\n";
    exit(1);
}

$failures = 0;
foreach (['/master-rumah', '/master-rumah/create', '/warga', '/warga/create'] as $path) {
    Illuminate\Support\Facades\Auth::login($admin);

    $request = Illuminate\Http\Request::create($path, 'GET');
    $request->setLaravelSession($app['session']->driver());

    $response = $kernel->handle($request);
    $status = $response->getStatusCode();
    $ok = $status === 200;

    echo ($ok ? 'PASS ' : 'FAIL ') . $path . ' (status ' . $status . ')' . PHP_EOL;

    if (!$ok) {
        $failures++;
        echo substr(strip_tags($response->getContent()), 0, 500) . PHP_EOL;
    }
}

echo PHP_EOL . ($failures === 0 ? 'SEMUA HALAMAN OK' : "GAGAL: {$failures}") . PHP_EOL;
exit($failures === 0 ? 0 : 1);
