<?php
// Sapu app/, resources/, database/ untuk mojibake di luar view.
$root = dirname(__DIR__);
$dirs = [$root . '/app', $root . '/resources', $root . '/database', $root . '/routes', $root . '/config'];
$found = [];

foreach ($dirs as $dir) {
    if (!is_dir($dir)) continue;
    $iterator = new RecursiveIteratorIterator(new RecursiveDirectoryIterator($dir, FilesystemIterator::SKIP_DOTS));
    foreach ($iterator as $file) {
        if (!$file->isFile()) continue;
        $ext = strtolower($file->getExtension());
        if (!in_array($ext, ['php', 'js', 'css', 'json'], true)) continue;

        $content = file_get_contents($file->getPathname());
        if (preg_match_all('/[\x{00C2}\x{00C3}\x{00E2}\x{00F0}\x{00EF}][\x{0080}-\x{00FF}\x{2018}-\x{2122}]+/u', $content, $m, PREG_OFFSET_CAPTURE)) {
            $lineNo = substr_count(substr($content, 0, $m[0][0][1]), "\n") + 1;
            $found[] = str_replace($root . '\\', '', $file->getPathname()) . ":" . $lineNo . " | " . implode(' ', array_unique(array_column($m[0], 0)));
        }
    }
}

echo $found ? implode("\n", $found) . "\n" : "TIDAK ADA MOJIBAKE\n";
