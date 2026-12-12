<?php
$path = dirname(__DIR__) . '/resources/views/notifikasi/index.blade.php';
$lines = file($path);
foreach ([933, 936, 939, 943, 946, 949, 952, 983, 1010, 1043, 1074, 1142, 1243] as $n) {
    $line = $lines[$n - 1];
    echo $n . " | " . trim($line) . "\n";
    echo "   HEX: " . strtoupper(implode(' ', str_split(bin2hex(trim($line)), 2))) . "\n";
}
