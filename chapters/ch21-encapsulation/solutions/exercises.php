<?php

declare(strict_types=1);

// 1. Invariant: always from 0 to 100.
final readonly class Percentage
{
    public function __construct(public int $value)
    {
        if ($value < 0 || $value > 100) {
            throw new InvalidArgumentException('A percentage goes from 0 to 100.');
        }
    }

    public function of(int $amount): int
    {
        return intdiv($amount * $this->value, 100);
    }
}
assert(new Percentage(18)->of(1000) === 180);

// 2. Invariant: never below zero. Check first, then change.
final class Stock
{
    public function __construct(private int $pieces = 0) {}

    public function receive(int $n): void
    {
        $this->pieces += max(0, $n);
    }

    public function sell(int $n): void
    {
        if ($n < 1 || $n > $this->pieces) {
            throw new DomainException("Can't sell $n, there are $this->pieces.");
        }
        $this->pieces -= $n;
    }

    public function available(): int
    {
        return $this->pieces;
    }
}
$stock = new Stock(5);
$stock->sell(3);
assert($stock->available() === 2);
try {
    $stock->sell(3);
    assert(false);
} catch (DomainException) {
    assert($stock->available() === 2);
}

// 3. Invariant: the end isn't before the start.
final readonly class DateRange
{
    public function __construct(public DateTimeImmutable $start, public DateTimeImmutable $end)
    {
        if ($end < $start) {
            throw new InvalidArgumentException('The end is before the start.');
        }
    }

    public function contains(DateTimeImmutable $day): bool
    {
        return $day >= $this->start && $day <= $this->end;
    }
}
$january = new DateRange(new DateTimeImmutable('2027-01-01'), new DateTimeImmutable('2027-01-31'));
assert($january->contains(new DateTimeImmutable('2027-01-15')));
assert(!$january->contains(new DateTimeImmutable('2027-02-01')));

// 4. The lamp knows its own state.
final class Lamp
{
    public private(set) bool $isOn = false;

    public function toggle(): void
    {
        $this->isOn = !$this->isOn;
    }
}
$lamp = new Lamp();
$lamp->toggle();
assert($lamp->isOn);

echo "All checks passed.\n";
