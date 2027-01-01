<?php

declare(strict_types=1);

final class BetterCart
{
    /** @var array<string, int> */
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
        $price = $this->find($name)
            ?? throw new OutOfBoundsException("There's no $name in the cart.");

        return $price * 1.18;
    }

    public function label(): string
    {
        return 'Lines: ' . count($this->lines);
    }
}
