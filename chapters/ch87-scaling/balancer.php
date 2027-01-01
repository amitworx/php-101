<?php

declare(strict_types=1);

final class LoadBalancer
{
    /** @var array<string, array{healthy: bool, open: int}> */
    private array $servers;

    public function __construct(string ...$names)
    {
        $this->servers = array_fill_keys($names, ['healthy' => true, 'open' => 0]);
    }

    public function check(string $name, bool $healthy): void
    {
        $this->servers[$name]['healthy'] = $healthy;
    }

    public function pick(): string
    {
        $healthy = array_filter($this->servers, fn (array $s): bool => $s['healthy']);
        if ($healthy === []) {
            throw new RuntimeException('503 Service Unavailable');
        }
        $open = array_map(fn (array $s): int => $s['open'], $healthy);
        $name = (string) array_search(min($open), $open, true);
        $this->servers[$name]['open']++;

        return $name;
    }

    public function finished(string $name): void
    {
        $this->servers[$name]['open']--;
    }
}

$balancer = new LoadBalancer('A', 'B', 'C');
echo 'Four visitors:    ', implode(' ', [$balancer->pick(), $balancer->pick(), $balancer->pick(), $balancer->pick()]), "\n";
$balancer->finished('B');
$balancer->finished('B');
echo 'B was quick:      ', $balancer->pick(), "\n";
$balancer->check('B', false);
echo 'B is being updated: ', implode(' ', [$balancer->pick(), $balancer->pick(), $balancer->pick()]), "\n";
