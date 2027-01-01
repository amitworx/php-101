<?php

declare(strict_types=1);

final readonly class Line
{
    public function __construct(public int $price, public int $quantity) {}

    public function total(): int { return $this->price * $this->quantity; }
}

final readonly class Order
{
    /** @param list<Line> $lines */
    public function __construct(public string $email, private array $lines) {}

    public function total(): int
    {
        return array_sum(array_map(fn (Line $line): int => $line->total(), $this->lines));
    }
}

$order = new Order('asha@example.com', [new Line(799, 1), new Line(30, 10)]);
echo $order->total(), "\n";
