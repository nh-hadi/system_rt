<?php

/**
 * Verifikasi rute, menu permission, dan kompilasi view Master Rumah / Data Warga.
 */

require __DIR__ . '/../vendor/autoload.php';
$app = require __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

$failures = [];
$check = function (string $label, bool $condition) use (&$failures) {
    echo ($condition ? 'PASS ' : 'FAIL ') . $label . PHP_EOL;
    if (!$condition) {
        $failures[] = $label;
    }
};

// --- Route terdaftar ---
foreach (['houses.index', 'houses.create', 'houses.store', 'houses.generate-block',
          'houses.show', 'houses.edit', 'houses.update', 'houses.reset-password',
          'houses.assign-tenant', 'houses.end-tenancy',
          'warga.end-residency'] as $name) {
    $check("route {$name}", Illuminate\Support\Facades\Route::has($name));
}

// --- Menu permission ---
config(['cache.default' => 'array', 'database.default' => 'sqlite', 'database.connections.sqlite.database' => ':memory:']);
app('cache')->setDefaultDriver('array');
Illuminate\Support\Facades\Cache::flush();

$menus = App\Models\RolePermission::getSystemMenus();
$check('menu houses terdaftar', isset($menus['houses']));
$check('fallback Ketua RT punya houses',
    App\Models\RolePermission::canRoleAccess('Ketua RT', 'houses'));
$check('fallback Warga tidak punya houses',
    !App\Models\RolePermission::canRoleAccess('Warga', 'houses'));

// --- Kompilasi view Blade ---
$blade = $app->make(Illuminate\View\Compilers\BladeCompiler::class);
foreach ([
    'houses/index.blade.php', 'houses/create.blade.php', 'houses/edit.blade.php',
    'warga/create.blade.php', 'warga/edit.blade.php', 'warga/show.blade.php',
    'layouts/sidebar.blade.php', 'layouts/topbar.blade.php', 'auth/login.blade.php',
] as $view) {
    $path = resource_path('views/' . $view);
    $compiled = $blade->compileString(file_get_contents($path));
    $tmp = tempnam(sys_get_temp_dir(), 'blade') . '.php';
    file_put_contents($tmp, $compiled);

    exec('php -l ' . escapeshellarg($tmp) . ' 2>&1', $out, $code);
    $check("blade compile {$view}", $code === 0);
    @unlink($tmp);
    $out = [];
}

echo PHP_EOL . (empty($failures) ? 'SEMUA PEMERIKSAAN LULUS' : 'GAGAL: ' . count($failures)) . PHP_EOL;
exit(empty($failures) ? 0 : 1);
