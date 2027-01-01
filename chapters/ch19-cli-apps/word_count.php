<?php

declare(strict_types=1);

// Usage: php word_count.php <file>
$path = $argv[1] ?? null;

if ($path === null) {
    fwrite(STDERR, "Usage: php word_count.php <file>\n");
    exit(2);
}

if (!is_readable($path)) {
    fwrite(STDERR, "I can't read \"$path\".\n");
    exit(1);
}

$words = preg_split('/\s+/', trim(file_get_contents($path)));
echo count($words), "\n";
