<?php

declare(strict_types=1);

// 1. a) Value  b) Entity: the number is its identity  c) Value, in most cases  d) Entity  e) Value

// 2. Here's the heart of it, without the rest of the class.
final readonly class SeatsReleased
{
    /** @param list<string> $seats */
    public function __construct(public string $visitor, public array $seats) {}
}
final class SmallShowing
{
    /** @var list<object> */
    public private(set) array $events = [];

    /** @param array<string, array{visitor: string, until: ?DateTimeImmutable}> $seats */
    public function __construct(public private(set) array $seats) {}

    public function release(string $visitor): void
    {
        $held = array_filter($this->seats, fn (array $s): bool => $s['visitor'] === $visitor && $s['until'] !== null);
        if ($held === []) {
            return;
        }
        $this->seats = array_diff_key($this->seats, $held);
        $this->events[] = new SeatsReleased($visitor, array_keys($held));
    }
}
$soon = new DateTimeImmutable('2027-01-15 18:10');
$showing = new SmallShowing([
    'A1' => ['visitor' => 'asha', 'until' => $soon],
    'A2' => ['visitor' => 'asha', 'until' => null],
    'A3' => ['visitor' => 'ben', 'until' => $soon],
]);
$showing->release('asha');
$showing->release('asha');
assert(array_keys($showing->seats) === ['A2', 'A3']);
assert(count($showing->events) === 1 && $showing->events[0]->seats === ['A1']);

// 3. One possible answer: "Reader with their open loans" is an aggregate, because of the rule "at most five".
//    "Copy" is one, because of "a copy is lent only once at a time". "Book" (title, author) is one of its own.
//    That both rules hold at the same time takes a unique index or an event in between.

// 4. importOrders() or whatever it does, RegisterUser and BlockUser, isVegetarian, cancel()

echo "All checks passed.\n";
