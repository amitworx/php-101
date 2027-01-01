<?php

// Needs Redis
declare(strict_types=1);

require __DIR__ . '/../../../vendor/autoload.php';

// 1. a) Object storage, and the name in the database  b) Redis  c) A JSON column  d) The database, always

// 2. The clock can be turned in a test.
final class ArrayCache
{
    /** @var array<string, array{mixed, int}> */
    private array $entries = [];

    /** @param Closure(): int $now */
    public function __construct(private readonly Closure $now) {}

    public function get(string $key): mixed
    {
        [$value, $until] = $this->entries[$key] ?? [null, 0];

        return ($this->now)() < $until ? $value : null;
    }

    public function set(string $key, mixed $value, int $seconds): void
    {
        $this->entries[$key] = [$value, ($this->now)() + $seconds];
    }
}
$time = 1000;
$cache = new ArrayCache(function () use (&$time): int {
    return $time;
});
$cache->set('a', 'tea', 60);
assert($cache->get('a') === 'tea');
$time = 1060;
assert($cache->get('a') === null);

// 3. Ask, make, keep.
function remember(ArrayCache $cache, string $key, int $seconds, callable $make): mixed
{
    $value = $cache->get($key);
    if ($value === null) {
        $value = $make();
        $cache->set($key, $value, $seconds);
    }

    return $value;
}
$made = 0;
$make = function () use (&$made): string {
    return 'made ' . ++$made;
};
assert(remember($cache, 'b', 60, $make) === 'made 1' && remember($cache, 'b', 60, $make) === 'made 1');

// 4. NX means "only if it doesn't exist yet". The expiry frees the lock if we crash.
function lock(Predis\Client $redis, string $name): bool
{
    return (string) $redis->set("lock:$name", '1', 'EX', 10, 'NX') === 'OK';
}
$redis = new Predis\Client(['host' => '127.0.0.1', 'port' => 6391], ['prefix' => 'ex52:' . getmypid() . ':']);
assert(lock($redis, 'report') === true && lock($redis, 'report') === false);
$redis->del('lock:report');

echo "All checks passed.\n";
