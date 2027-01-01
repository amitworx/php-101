<?php

declare(strict_types=1);

function saveSafely(string $path, string $contents): void
{
    $temporary = tempnam(dirname($path), 'tmp');
    file_put_contents($temporary, $contents);
    rename($temporary, $path);
}

$path = __DIR__ . '/out_settings.txt';
saveSafely($path, 'theme=dark');
saveSafely($path, 'theme=light');

echo file_get_contents($path), "\n";
unlink($path);
