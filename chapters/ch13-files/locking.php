<?php

declare(strict_types=1);

function countVisit(string $path): int
{
    $file = fopen($path, 'c+b');
    flock($file, LOCK_EX);

    $visits = (int) stream_get_contents($file) + 1;

    rewind($file);
    ftruncate($file, 0);
    fwrite($file, (string) $visits);
    fflush($file);

    flock($file, LOCK_UN);
    fclose($file);

    return $visits;
}

$path = __DIR__ . '/out_visits.txt';
countVisit($path);
countVisit($path);
echo 'Visits: ', countVisit($path), "\n";
unlink($path);
