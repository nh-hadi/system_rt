<?php

require __DIR__ . '/../vendor/autoload.php';

$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;

echo "Updating database to RT 02...\n";

DB::table('kartu_keluargas')->update([
    'rt_rw' => 'RT 02 / RW 05'
]);

DB::statement("UPDATE kartu_keluargas SET address = REPLACE(address, 'RT 01', 'RT 02') WHERE address LIKE '%RT 01%'");
DB::statement("UPDATE penguruses SET position = REPLACE(position, 'RT 01', 'RT 02') WHERE position LIKE '%RT 01%'");
DB::statement("UPDATE penguruses SET position = REPLACE(position, 'RT.01', 'RT.02') WHERE position LIKE '%RT.01%'");

echo "Database update completed successfully!\n";
