<?php

declare(strict_types=1);

use Predis\Client;

final readonly class CalmCache
{
    public function __construct(private Client $redis, private string $prefix) {}

    /** @param callable(): mixed $calculate */
    public function remember(string $key, int $fresh, int $stale, int $now, callable $calculate): mixed
    {
        $entry = json_decode($this->redis->get($this->prefix . $key) ?? 'null', true);
        if ($entry !== null && $entry['until'] > $now) {
            return $entry['value'];
        }
        $gotLock = $this->redis->set("{$this->prefix}lock:$key", '1', 'EX', 10, 'NX') !== null;
        if (!$gotLock && $entry !== null) {
            return $entry['value']; // somebody is already working on it
        }
        $value = $calculate();
        $this->redis->setex($this->prefix . $key, $fresh + $stale, json_encode(['value' => $value, 'until' => $now + $fresh], JSON_THROW_ON_ERROR));
        $this->redis->del("{$this->prefix}lock:$key");

        return $value;
    }
}
