<?php

declare(strict_types=1);

$file = __DIR__ . '/out_exercise.txt';

// 1. Read the lines and keep those with an a.
file_put_contents($file, "apple\nplum\nmango\nfig\nbanana\n");
$withA = array_filter(file($file, FILE_IGNORE_NEW_LINES), fn ($line) => str_contains($line, 'a'));
assert(array_values($withA) === ['apple', 'mango', 'banana']);

// 2. One line at a time, so the size doesn't matter.
function countLines(string $path): int
{
    $stream = fopen($path, 'rb');
    $lines = 0;
    while (fgets($stream) !== false) {
        $lines++;
    }
    fclose($stream);

    return $lines;
}
assert(countLines($file) === 5);
unlink($file);

// 3. Divide by 1024 until the number is small.
function humanSize(int $bytes): string
{
    $units = ['B', 'KB', 'MB', 'GB', 'TB'];
    $size = $bytes;
    $step = 0;
    while ($size >= 1024 && $step < count($units) - 1) {
        $size /= 1024;
        $step++;
    }

    return sprintf('%.1f %s', $size, $units[$step]);
}
assert(humanSize(2048) === '2.0 KB' && humanSize(5_242_880) === '5.0 MB');

// 4. Count up until the name is free.
function freeName(string $path): string
{
    ['dirname' => $dir, 'filename' => $name, 'extension' => $ext] = pathinfo($path);
    for ($i = 1; file_exists($path); $i++) {
        $path = "$dir/$name-$i.$ext";
    }

    return $path;
}
$photo = __DIR__ . '/out_photo.jpg';
assert(freeName($photo) === $photo);
touch($photo);
assert(basename(freeName($photo)) === 'out_photo-1.jpg');
unlink($photo);

echo "All checks passed.\n";
