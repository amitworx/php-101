<?php

// Needs Redis
declare(strict_types=1);

require __DIR__ . '/../../../vendor/autoload.php';

// 1. a) public, max-age=31536000, immutable  b) no-store  c) public, max-age=60, stale-while-revalidate=600
//    d) private, no-cache, or no-store

// 2. Between 90 and 110 percent.
function ttlWithJitter(int $seconds, Random\Randomizer $random): int
{
    return $random->getInt((int) ($seconds * 0.9), (int) ($seconds * 1.1));
}
$random = new Random\Randomizer(new Random\Engine\Mt19937(1));
$times = array_map(fn (): int => ttlWithJitter(300, $random), range(1, 200));
assert(min($times) >= 270 && max($times) <= 330 && count(array_unique($times)) > 30);

// 3. Otherwise, every request for an unknown ID goes through to the database. Attackers like that.
function rememberMissing(Predis\Client $redis, string $key, int $seconds, callable $find): ?string
{
    $stored = $redis->get($key);
    if ($stored !== null) {
        return json_decode($stored, true)['value'];
    }
    $value = $find();
    $redis->setex($key, $value === null ? 10 : $seconds, json_encode(['value' => $value]));

    return $value;
}
$redis = new Predis\Client('tcp://127.0.0.1:6391');
$key = 'ch85:' . bin2hex(random_bytes(4)) . ':nobody';
$questions = 0;
$find = function () use (&$questions): ?string {
    $questions++;

    return null;
};
assert(rememberMissing($redis, $key, 300, $find) === null && rememberMissing($redis, $key, 300, $find) === null);
assert($questions === 1 && $redis->ttl($key) <= 10);

// 4. report:{user}:03, and the yearly report too. With tags or a generation for each user, you can't forget any.

echo "All checks passed.\n";
