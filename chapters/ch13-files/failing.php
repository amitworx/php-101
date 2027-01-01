<?php

declare(strict_types=1);

function readText(string $path): string
{
    if (!is_file($path)) {
        throw new RuntimeException("There's no file called " . basename($path));
    }

    $text = file_get_contents($path);
    if ($text === false) {
        throw new RuntimeException('I could not read ' . basename($path));
    }

    return $text;
}

try {
    echo readText(__DIR__ . '/missing.txt');
} catch (RuntimeException $problem) {
    echo 'Sorry: ', $problem->getMessage(), "\n";
}
