<?php

declare(strict_types=1);

use Predis\Client;

final readonly class Cache
{
    public function __construct(private Client $redis, private string $prefix = '') {}

    /**
     * @template T
     * @param callable(): T $calculate
     * @return T
     */
    public function remember(string $key, int $seconds, callable $calculate): mixed
    {
        $stored = $this->redis->get($this->prefix . $key);
        if ($stored !== null) {
            return json_decode($stored, true, flags: JSON_THROW_ON_ERROR);
        }
        $value = $calculate();
        $this->redis->setex($this->prefix . $key, $seconds, json_encode($value, JSON_THROW_ON_ERROR));

        return $value;
    }

    public function forget(string $key): void
    {
        $this->redis->del($this->prefix . $key);
    }
}
