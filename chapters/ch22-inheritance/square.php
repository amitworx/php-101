<?php

declare(strict_types=1);

class Rectangle
{
    public function __construct(protected int $width, protected int $height) {}

    public function setWidth(int $width): void { $this->width = $width; }

    public function area(): int { return $this->width * $this->height; }
}

class Square extends Rectangle
{
    public function __construct(int $side) { parent::__construct($side, $side); }

    #[\Override]
    public function setWidth(int $width): void { $this->width = $this->height = $width; }
}

function doubleTheWidth(Rectangle $shape): string
{
    $before = $shape->area();
    $shape->setWidth(20);

    return "$before => {$shape->area()}";
}

echo doubleTheWidth(new Rectangle(10, 10)), "\n";
echo doubleTheWidth(new Square(10)), "\n";
