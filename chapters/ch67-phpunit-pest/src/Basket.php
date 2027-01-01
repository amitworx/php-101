<?php

declare(strict_types=1);

final class Basket
{
    /** @var array<string, array{price: int, quantity: int}> */
    private array $lines = [];

    public function add(string $product, int $price, int $quantity = 1): void
    {
        if ($quantity < 1) {
            throw new InvalidArgumentException("The quantity must be at least 1, not $quantity.");
        }
        $this->lines[$product] = [
            'price' => $price,
            'quantity' => ($this->lines[$product]['quantity'] ?? 0) + $quantity,
        ];
    }

    public function total(): int
    {
        $sum = array_sum(array_map(fn (array $l): int => $l['price'] * $l['quantity'], $this->lines));

        return $sum >= 100_00 ? intdiv($sum * 90, 100) : $sum;
    }

    /** @return list<string> */
    public function products(): array
    {
        return array_keys($this->lines);
    }
}
