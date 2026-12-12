<?php
// Sapu semua view: deteksi & perbaiki mojibake UTF-8 dobel-encode.
$root = dirname(__DIR__);

$map = [
    'C3A2E282ACC2A2'           => '&bull;',
    'C3A2E282ACE2809D'         => '&mdash;',
    'C3A2E282ACE2809C'         => '&ldquo;',
    'C3A2C5BEE2809D'           => '&rarr;',
    'C3A2C593E2809C'           => '<i class="fas fa-check"></i>',
    'C3B0C5B8E2809CC2B7'       => '<i class="fas fa-receipt"></i>',
    'C3A2C5A1C2A0C3AFC2B8C28F' => '<i class="fas fa-triangle-exclamation"></i>',
    'C3B0C5B8E28099C2B3'       => '<i class="fas fa-money-bill-transfer"></i>',
    'C3B0C5B8E2809CE2809E'     => '<i class="fas fa-file-invoice"></i>',
    'C3A2C29DE2809C'           => '<i class="fas fa-circle-question"></i>',
    'C3B0C5B8E284A2C28F'       => '<i class="fas fa-hands-praying"></i>',
    'C3A2C593E280A2'           => '<i class="fas fa-xmark"></i>',
];

$iterator = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($root . '/resources/views', FilesystemIterator::SKIP_DOTS)
);

$fixed = [];
$leftover = [];

foreach ($iterator as $file) {
    if (!$file->isFile() || !str_ends_with($file->getFilename(), '.blade.php')) {
        continue;
    }

    $path = $file->getPathname();
    $content = file_get_contents($path);
    $before = $content;

    foreach ($map as $hex => $replacement) {
        $content = str_replace(hex2bin($hex), $replacement, $content);
    }

    if ($content !== $before) {
        file_put_contents($path, $content);
        $fixed[] = str_replace($root . '\\', '', $path);
    }

    if (preg_match_all('/[\x{00C2}\x{00C3}\x{00E2}\x{00F0}\x{00EF}][\x{0080}-\x{00FF}\x{2018}-\x{2122}]+/u', $content, $m)) {
        $leftover[str_replace($root . '\\', '', $path)] = implode(' ', array_unique($m[0]));
    }
}

echo "FIXED (" . count($fixed) . "):\n" . implode("\n", $fixed) . "\n";
echo "SISA MOJIBAKE (" . count($leftover) . "):\n";
foreach ($leftover as $f => $tokens) {
    echo " - {$f}: {$tokens}\n";
}
