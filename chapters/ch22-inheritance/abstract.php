<?php

declare(strict_types=1);

abstract class Shape
{
    abstract public function area(): float;

    public function describe(): string
    {
        return static::class . ' with an area of ' . round($this->area(), 1);
    }
}

final class Circle extends Shape
{
    public function __construct(private readonly float $radius) {}

    #[\Override]
    public function area(): float
    {
        return M_PI * $this->radius ** 2;
    }
}

final class Square extends Shape
{
    public function __construct(private readonly float $side) {}

    #[\Override]
    public function area(): float
    {
        return $this->side ** 2;
    }
}

foreach ([new Circle(2), new Square(3)] as $shape) {
    echo $shape->describe(), "\n";
}

try {
    new Shape();
} catch (Error $problem) {
    echo $problem->getMessage(), "\n";
}
