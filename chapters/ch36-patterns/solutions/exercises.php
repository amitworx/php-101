<?php

declare(strict_types=1);

// 1. A decorator: the same interface outside and inside.
interface Greeter
{
    public function greet(string $name): string;
}
final class SimpleGreeter implements Greeter
{
    public function greet(string $name): string
    {
        return "Hello $name";
    }
}
final readonly class UppercaseGreeter implements Greeter
{
    public function __construct(private Greeter $inner) {}

    public function greet(string $name): string
    {
        return mb_strtoupper($this->inner->greet($name)) . '!';
    }
}
assert(new UppercaseGreeter(new SimpleGreeter())->greet('Asha') === 'HELLO ASHA!');

// 2. A strategy, as a closure.
function shippingCost(int $grams, Closure $rule): int
{
    return $rule($grams);
}
$flat = fn (int $grams): int => 50;
$byWeight = fn (int $grams): int => (int) ceil($grams / 100) * 10;
assert(shippingCost(250, $flat) === 50 && shippingCost(250, $byWeight) === 30);

// 3. An adapter: PHP's class behind our interface.
interface Clock
{
    public function today(): string;
}
final readonly class PhpClock implements Clock
{
    public function __construct(private DateTimeImmutable $now = new DateTimeImmutable()) {}

    public function today(): string
    {
        return $this->now->format('Y-m-d');
    }
}
assert(new PhpClock(new DateTimeImmutable('2027-01-15 18:30'))->today() === '2027-01-15');

// 4. An observer with a safety net.
final class Events
{
    /** @var array<class-string, list<Closure>> */
    private array $listeners = [];

    public function listen(string $event, Closure $listener): void
    {
        $this->listeners[$event][] = $listener;
    }

    /** @return list<Throwable> */
    public function dispatch(object $event): array
    {
        $errors = [];
        foreach ($this->listeners[$event::class] ?? [] as $listener) {
            try {
                $listener($event);
            } catch (Throwable $error) {
                $errors[] = $error;
            }
        }

        return $errors;
    }
}
$heard = [];
$events = new Events();
$events->listen(ArrayObject::class, fn () => throw new RuntimeException('The mail server is down.'));
$events->listen(ArrayObject::class, function () use (&$heard): void {
    $heard[] = 'warehouse';
});
$errors = $events->dispatch(new ArrayObject());
assert(count($errors) === 1 && $heard === ['warehouse']);

echo "All checks passed.\n";
