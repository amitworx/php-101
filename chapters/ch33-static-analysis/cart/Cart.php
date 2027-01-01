<?php

declare(strict_types=1);

final class Cart
{
    private array $lines = [];

    public function add(string $name, int $price): void
    {
        $this->lines[$name] = $price;
    }

    public function find(string $name): ?int
    {
        return $this->lines[$name] ?? null;
    }

    public function priceWithTax(string $name): float
    {
        return $this->find($name) * 1.18;
    }

    public function label(): string
    {
        return 'Lines: ' . $this->countLines();
    }
}
