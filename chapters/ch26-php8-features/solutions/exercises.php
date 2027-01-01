<?php

declare(strict_types=1);

// 1 and 2. One stored value, one computed value, one guard.
final class Temperature
{
    public float $celsius {
        set(float $value) {
            if ($value < -273.15) {
                throw new InvalidArgumentException('Nothing is that cold.');
            }
            $this->celsius = $value;
        }
    }

    public float $fahrenheit {
        get => $this->celsius * 9 / 5 + 32;
    }

    public function __construct(float $celsius)
    {
        $this->celsius = $celsius;
    }
}
$water = new Temperature(100.0);
assert($water->fahrenheit === 212.0);
$water->celsius = 0.0;
assert($water->fahrenheit === 32.0);
try {
    $water->celsius = -300.0;
    assert(false);
} catch (InvalidArgumentException) {
    assert($water->celsius === 0.0);
}

// 3. Public to read, private to write.
final class Score
{
    public private(set) int $points = 0;

    public function win(int $points): void
    {
        $this->points += max(0, $points);
    }
}
$score = new Score();
$score->win(10);
$score->win(-3);
assert($score->points === 10);
try {
    $score->points = 99;
    assert(false);
} catch (Error) {
    assert($score->points === 10);
}

// 4. The bigger of min and value, but not more than max.
function keepBetween(int $value, int $min, int $max): int
{
    return min($max, max($min, $value));
}
assert(keepBetween(130, 0, 100) === 100);
assert(keepBetween(-5, 0, 100) === 0);
assert(keepBetween(42, 0, 100) === 42);

echo "All checks passed.\n";
