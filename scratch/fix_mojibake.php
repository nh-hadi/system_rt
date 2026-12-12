<?php
// Perbaiki karakter mojibake (UTF-8 ter-encode ganda) pada view notifikasi & tagihan.
$files = [
    dirname(__DIR__) . '/resources/views/notifikasi/index.blade.php',
    dirname(__DIR__) . '/resources/views/portal-warga/tagihan.blade.php',
];

// peta: byte mojibake (hex) => pengganti
$map = [
    'C3A2E282ACC2A2'                                  => '&bull;',                       // â€¢
    'C3A2E282ACE2809D'                                => '&mdash;',                      // â€”
    'C3A2C593E2809C'                                  => '<i class="fas fa-check"></i>', // âœ“
    'C3B0C5B8E2809CC2B7'                              => '<i class="fas fa-receipt"></i>', // ðŸ“·
    'C3A2C5A1C2A0C3AFC2B8C28F'                        => '<i class="fas fa-triangle-exclamation"></i>', // âš  ï¸
    'C3B0C5B8E28099C2B3'                              => '<i class="fas fa-money-bill-transfer"></i>', // ðŸ’³
    'C3B0C5B8E2809CE2809E'                            => '<i class="fas fa-file-invoice"></i>', // ðŸ“„
    'C3A2C29DE2809C'                                  => '<i class="fas fa-circle-question"></i>', // â “
    'C3B0C5B8E284A2C28F'                              => '<i class="fas fa-hands-praying"></i>', // ðŸ™
    'C3A2C593E280A2'                                  => '<i class="fas fa-xmark"></i>', // âœ•
];

$total = 0;
foreach ($files as $file) {
    $content = file_get_contents($file);
    $before = $content;

    foreach ($map as $hex => $replacement) {
        $needle = hex2bin($hex);
        $content = str_replace($needle, $replacement, $content);
    }

    // Sisa token mojibake yang belum terpetakan
    if (preg_match_all('/[\x{00C2}\x{00C3}\x{00E2}\x{00F0}\x{00EF}][\x{0080}-\x{00FF}\x{2018}-\x{2122}]+/u', $content, $m)) {
        echo "SISA di " . basename($file) . ': ' . implode(' ', array_unique($m[0])) . "\n";
    }

    if ($content !== $before) {
        file_put_contents($file, $content);
        $total++;
        echo "FIXED " . basename($file) . "\n";
    } else {
        echo "NO CHANGE " . basename($file) . "\n";
    }
}

echo "SELESAI: {$total} file diperbarui\n";
