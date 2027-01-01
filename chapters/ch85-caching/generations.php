<?php

// Needs Redis
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
require __DIR__ . '/src/Cache.php';

$redis = new Predis\Client('tcp://127.0.0.1:6391');
$prefix = 'ch85:' . bin2hex(random_bytes(4)) . ':';
$cache = new Cache($redis, $prefix);

$page = function (string $category, int $number) use ($cache, $redis, $prefix): void {
    $generation = $redis->get("{$prefix}generation:$category") ?? '0';
    echo "$category, page $number: ", $cache->remember("list:$category:$generation:$number", 300, function (): string {
        return 'freshly made';
    }) === 'freshly made' ? '' : '?', "generation $generation\n";
};

$page('lamps', 1);
$page('lamps', 2);
$redis->incr("{$prefix}generation:lamps"); // one step, and all lamp pages are out of date
$redis->expire("{$prefix}generation:lamps", 3600);
$page('lamps', 1);
$page('mugs', 1);
