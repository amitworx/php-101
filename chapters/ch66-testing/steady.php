<?php

declare(strict_types=1);

interface Clock
{
    public function now(): DateTimeImmutable;
}

final readonly class SystemClock implements Clock
{
    public function now(): DateTimeImmutable
    {
        return new DateTimeImmutable();
    }
}

final class FrozenClock implements Clock
{
    public function __construct(private DateTimeImmutable $time) {}

    public function now(): DateTimeImmutable
    {
        return $this->time;
    }

    public function advance(string $by): void
    {
        $this->time = $this->time->modify($by);
    }
}

final readonly class Greeter
{
    public function __construct(private Clock $clock) {}

    public function greet(): string
    {
        return (int) $this->clock->now()->format('G') < 12 ? 'Good morning' : 'Good day';
    }
}

/** @param non-empty-list<string> $names */
function drawWinner(array $names, Random\Randomizer $random): string
{
    return $names[$random->getInt(0, count($names) - 1)];
}

$clock = new FrozenClock(new DateTimeImmutable('2027-01-15 11:59'));
$greeter = new Greeter($clock);
echo $greeter->greet(), "\n";
$clock->advance('+1 minute');
echo $greeter->greet(), "\n";

$draw = fn (): string => drawWinner(['Asha', 'Ben', 'Cleo'], new Random\Randomizer(new Random\Engine\Mt19937(7)));
echo $draw() === $draw() ? "The same winner each time\n" : "Not the same\n";
