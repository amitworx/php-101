<?php

declare(strict_types=1);

final class OrderLine
{
    public function __construct(
        private readonly string $product,
        private readonly int $price,
        private readonly int $quantity,
    ) {}

    public function total(): int
    {
        return $this->price * $this->quantity;
    }

    public function describe(): string
    {
        return "$this->quantity x $this->product = {$this->total()}";
    }
}

$asArray = ['product' => 'Pen', 'price' => 30, 'quantity' => 4];
echo $asArray['quantity'] * $asArray['price'], "\n";
echo $asArray['quantiy'] ?? 'a typo, and nobody noticed', "\n";

$line = new OrderLine('Pen', 30, 4);
echo $line->describe(), "\n";
