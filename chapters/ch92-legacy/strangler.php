<?php

declare(strict_types=1);

final class Strangler
{
    /** @var array<string, callable(): string> */
    private array $new = [];

    /** @param callable(string): string $old */
    public function __construct(private $old) {}

    public function moved(string $path, callable $page): void
    {
        $this->new[$path] = $page;
    }

    public function handle(string $path): string
    {
        return isset($this->new[$path]) ? '[new] ' . $this->new[$path]() : '[old] ' . ($this->old)($path);
    }
}

$site = new Strangler(fn (string $path): string => "page $path from 2009");
$site->moved('/products', fn (): string => 'the product list');
foreach (['/products', '/basket', '/invoices'] as $path) {
    echo $site->handle($path), "\n";
}
