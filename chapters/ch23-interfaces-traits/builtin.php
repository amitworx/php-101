<?php

declare(strict_types=1);

final readonly class Money implements JsonSerializable, Stringable
{
    public function __construct(private int $paise) {}

    public function __toString(): string
    {
        return '₹' . number_format($this->paise / 100, 2);
    }

    public function jsonSerialize(): array
    {
        return ['amount' => $this->paise, 'currency' => 'INR'];
    }
}

$price = new Money(79900);
echo "It costs $price.\n";
echo json_encode(['product' => 'Lamp', 'price' => $price]), "\n";
