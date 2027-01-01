<?php

declare(strict_types=1);

// 1. After notFound(), nothing else can happen.
function notFound(string $what): never
{
    throw new OutOfBoundsException("There's no $what here.");
}

/** @param array<string, string> $items */
function find(array $items, string $key): string
{
    return $items[$key] ?? notFound($key);
}
assert(find(['a' => 'apple'], 'a') === 'apple');
try {
    find([], 'b');
    assert(false);
} catch (OutOfBoundsException $problem) {
    assert($problem->getMessage() === "There's no b here.");
}

// 2. Covariance: ArrayObject is more exact than object.
interface Factory
{
    public function create(): object;
}
final class ListFactory implements Factory
{
    public function create(): ArrayObject
    {
        return new ArrayObject();
    }
}
assert(count(new ListFactory()->create()) === 0);

// 3. The shape of each line is written down for people and tools.
/** @param list<array{name: string, price: int}> $lines */
function total(array $lines): int
{
    return array_sum(array_column($lines, 'price'));
}
assert(total([['name' => 'Pen', 'price' => 30], ['name' => 'Pad', 'price' => 60]]) === 90);

// 4. a) Yes. b) No, write (A&B)|(A&C). c) Yes, a child may accept more.

echo "All checks passed.\n";
