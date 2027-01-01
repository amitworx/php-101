<?php

declare(strict_types=1);

function safePath(string $folder, string $wish): ?string
{
    $base = realpath($folder);
    $path = str_contains($wish, "\0") ? false : realpath("$folder/$wish");

    return $base !== false && $path !== false && is_file($path) && str_starts_with($path, $base . DIRECTORY_SEPARATOR)
        ? $path
        : null;
}

foreach (['paths.php', '../ch63-web-defences/csp.php', '../../composer.json', "csp.php\0.jpg", 'missing.txt', '.'] as $wish) {
    $path = safePath(__DIR__, $wish);
    echo str_pad(addcslashes($wish, "\0"), 32), $path === null ? 'no' : 'yes: ' . basename($path), "\n";
}
