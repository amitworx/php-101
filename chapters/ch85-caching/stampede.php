<?php

// Needs Redis
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
require __DIR__ . '/src/CalmCache.php';

$cache = new CalmCache(new Predis\Client('tcp://127.0.0.1:6391'), 'ch85:' . bin2hex(random_bytes(4)) . ':');
$ask = fn (int $now, callable $calculate): mixed => $cache->remember('home', fresh: 60, stale: 600, now: $now, calculate: $calculate);

echo $ask(0, fn (): string => 'version 1'), "\n";
echo $ask(30, fn (): string => 'version 2'), " (still fresh)\n";
// At second 61, it's out of date. While the first visitor calculates, a second one arrives:
echo 'First visitor:  ', $ask(61, function () use ($ask): string {
    echo 'Second visitor: ', $ask(61, fn (): string => 'never called'), " (old, but at once)\n";

    return 'version 2';
}), "\n";
