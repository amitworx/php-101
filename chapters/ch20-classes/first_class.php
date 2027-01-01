<?php

declare(strict_types=1);

class Product
{
    public string $name = 'unnamed';
    public int $price = 0;

    public function label(): string
    {
        return "$this->name for $this->price rupees";
    }
}

$lamp = new Product();
$lamp->name = 'Lamp';
$lamp->price = 799;

$desk = new Product();
$desk->name = 'Desk';
$desk->price = 4500;

echo $lamp->label(), "\n";
echo $desk->label(), "\n";
