<?php

// Needs PHP 8.5
declare(strict_types=1);

final readonly class Price
{
    public function __construct(public int $rupees) {}

    #[\NoDiscard('a Price never changes, so use the new one')]
    public function plus(int $rupees): self
    {
        return new self($this->rupees + $rupees);
    }
}

$price = new Price(100);
$price->plus(50);
echo $price->rupees, "\n";
