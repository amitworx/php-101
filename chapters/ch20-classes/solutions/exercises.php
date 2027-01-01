<?php

declare(strict_types=1);

// 1 and 3. Two properties, two questions, and a second way to build one.
final class Rectangle
{
    public function __construct(
        private readonly int $width,
        private readonly int $height,
    ) {
        if ($width <= 0 || $height <= 0) {
            throw new InvalidArgumentException('Both sides must be more than zero.');
        }
    }

    public static function square(int $side): self
    {
        return new self($side, $side);
    }

    public function area(): int
    {
        return $this->width * $this->height;
    }

    public function isSquare(): bool
    {
        return $this->width === $this->height;
    }
}
assert(new Rectangle(3, 5)->area() === 15 && !new Rectangle(3, 5)->isSquare());
assert(Rectangle::square(4)->area() === 16 && Rectangle::square(4)->isSquare());

// 2. The value is private. The methods are the only way in.
final class Counter
{
    private int $value = 0;

    public function up(): void
    {
        $this->value++;
    }

    public function reset(): void
    {
        $this->value = 0;
    }

    public function value(): int
    {
        return $this->value;
    }
}
$counter = new Counter();
$counter->up();
$counter->up();
assert($counter->value() === 2);
$counter->reset();
assert($counter->value() === 0);

// 4. It prints 1. $a and $b are two keys to the same object.
$a = new Counter();
$b = $a;
$b->up();
assert($a->value() === 1);

echo "All checks passed.\n";
