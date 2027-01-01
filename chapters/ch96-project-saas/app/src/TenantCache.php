<?php

declare(strict_types=1);

namespace Tasklight;

use Symfony\Contracts\Cache\CacheInterface;
use Symfony\Contracts\Cache\ItemInterface;

final readonly class TenantCache
{
    public function __construct(private CacheInterface $cache, private Tenant $tenant) {}

    public function get(string $name, callable $load, int $seconds = 300): mixed
    {
        return $this->cache->get($this->key($name), function (ItemInterface $item) use ($load, $seconds): mixed {
            $item->expiresAfter($seconds);

            return $load();
        });
    }

    public function forget(string $name): void
    {
        $this->cache->delete($this->key($name));
    }

    private function key(string $name): string
    {
        return "tenant.{$this->tenant->id}.$name";
    }
}
