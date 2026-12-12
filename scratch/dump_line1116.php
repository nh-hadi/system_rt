<?php
$path = dirname(__DIR__) . '/resources/views/portal-warga/tagihan.blade.php';
$lines = file($path);
$line = $lines[1115];
echo trim($line) . "\n";
echo "HEX: " . strtoupper(implode(' ', str_split(bin2hex(trim($line)), 2))) . "\n";
