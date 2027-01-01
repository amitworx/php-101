<?php

declare(strict_types=1);

namespace Shop\Catalog;

final readonly class Product
{
    public function __construct(
        public string $name,
        public int $price,
    ) {}

    public function label(): string
    {
        return "$this->name: $this->price rupees";
    }
}
