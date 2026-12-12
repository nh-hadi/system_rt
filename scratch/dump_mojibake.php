<?php
$files = [
    'resources/views/notifikasi/index.blade.php',
    'resources/views/portal-warga/tagihan.blade.php',
];

foreach ($files as $rel) {
    $path = dirname(__DIR__) . '/' . $rel;
    $lines = file($path);
    foreach ($lines as $i => $line) {
        if (preg_match('/[\x{00C2}\x{00C3}\x{00E2}\x{00F0}\x{00EF}][\x{0080}-\x{00FF}\x{2018}-\x{2122}]/u', $line)) {
            // Ambil token mojibake unik dalam baris ini
            preg_match_all('/[\x{00C2}\x{00C3}\x{00E2}\x{00F0}\x{00EF}](?:[\x{0080}-\x{00FF}\x{2018}-\x{2122}])+/u', $line, $m);
            foreach (array_unique($m[0]) as $tok) {
                $hex = strtoupper(implode(' ', str_split(bin2hex($tok), 2)));
                echo ($i + 1) . " | $tok | $hex\n";
            }
        }
    }
}
