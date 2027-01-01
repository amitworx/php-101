<?php

declare(strict_types=1);

class Product
{
    public function __construct(
        public string $name,
        public int $price,
    ) {
        if ($price < 0) {
            throw new InvalidArgumentException('A price can\'t be negative.');
        }
    }

    public function label(): string
    {
        return "$this->name for $this->price rupees";
    }
}

echo new Product('Lamp', 799)->label(), "\n";
echo new Product(price: 30, name: 'Pen')->label(), "\n";

try {
    new Product('Magic wand', -5);
} catch (InvalidArgumentException $problem) {
    echo $problem->getMessage(), "\n";
}
