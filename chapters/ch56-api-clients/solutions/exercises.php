<?php

declare(strict_types=1);

// 1. a) and b). c) might pay twice, and d) is wrong in itself.

// 2. Seconds or a date. Never less than zero.
function parseRetryAfter(string $value, int $now): ?int
{
    if (ctype_digit($value)) {
        return (int) $value;
    }
    $date = DateTimeImmutable::createFromFormat('D, d M Y H:i:s \G\M\T', $value, new DateTimeZone('UTC'));

    return $date === false ? null : max(0, $date->getTimestamp() - $now);
}
$now = new DateTimeImmutable('2027-01-15 09:59:30', new DateTimeZone('UTC'))->getTimestamp();
assert(parseRetryAfter('120', $now) === 120);
assert(parseRetryAfter('Fri, 15 Jan 2027 10:00:00 GMT', $now) === 30);
assert(parseRetryAfter('soon', $now) === null);

// 3. An old answer is better than none.
interface Weather
{
    public function temperature(string $city): float;
}
final class CachingWeather implements Weather
{
    /** @var array<string, array{float, int}> */
    private array $known = [];

    /** @param Closure(): int $now */
    public function __construct(private readonly Weather $inner, private readonly Closure $now) {}

    public function temperature(string $city): float
    {
        [$value, $at] = $this->known[$city] ?? [null, 0];
        if ($value !== null && ($this->now)() < $at + 600) {
            return $value;
        }
        try {
            $fresh = $this->inner->temperature($city);
            $this->known[$city] = [$fresh, ($this->now)()];

            return $fresh;
        } catch (RuntimeException $problem) {
            return $value ?? throw $problem;
        }
    }
}
$service = new class implements Weather {
    public int $calls = 0;
    public bool $down = false;

    public function temperature(string $city): float
    {
        $this->calls++;

        return $this->down ? throw new RuntimeException('down') : 30.0 + $this->calls;
    }
};
$time = 0;
$weather = new CachingWeather($service, function () use (&$time): int {
    return $time;
});
assert($weather->temperature('Pune') === 31.0 && $weather->temperature('Pune') === 31.0 && $service->calls === 1);
$time = 700;
$service->down = true;
assert($weather->temperature('Pune') === 31.0 && $service->calls === 2);

// 4. What's left of the total?
final readonly class Budget
{
    private float $end;

    /** @param Closure(): float $now */
    public function __construct(float $seconds, private Closure $now)
    {
        $this->end = $now() + $seconds;
    }

    public function timeout(float $wish): float
    {
        $left = $this->end - ($this->now)();

        return $left > 0 ? min($wish, $left) : throw new RuntimeException('The time is used up.');
    }
}
$clock = 0.0;
$budget = new Budget(3.0, function () use (&$clock): float {
    return $clock;
});
assert($budget->timeout(2.0) === 2.0);
$clock = 2.5;
assert($budget->timeout(2.0) === 0.5);

echo "All checks passed.\n";
