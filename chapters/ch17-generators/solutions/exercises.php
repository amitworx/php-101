<?php

declare(strict_types=1);

// 1. Start at an even number and go up in twos.
function evens(int $from, int $to): Generator
{
    for ($i = $from + abs($from % 2); $i <= $to; $i += 2) {
        yield $i;
    }
}
assert(iterator_to_array(evens(3, 9)) === [4, 6, 8]);

// 2. Two variables move along together. break keeps it from running forever.
function fibonacci(): Generator
{
    [$a, $b] = [1, 1];
    while (true) {
        yield $a;
        [$a, $b] = [$b, $a + $b];
    }
}
$first = [];
foreach (fibonacci() as $number) {
    $first[] = $number;
    if (count($first) === 10) {
        break;
    }
}
assert($first === [1, 1, 2, 3, 5, 8, 13, 21, 34, 55]);

// 3. Keep the keys, change the values.
function map(iterable $items, callable $change): Generator
{
    foreach ($items as $key => $item) {
        yield $key => $change($item);
    }
}
assert(iterator_to_array(map(['a' => 2], fn ($n) => $n * 10)) === ['a' => 20]);

// 4. Collect until the packet is full. Don't forget the rest.
function chunks(iterable $items, int $size): Generator
{
    $packet = [];
    foreach ($items as $item) {
        $packet[] = $item;
        if (count($packet) === $size) {
            yield $packet;
            $packet = [];
        }
    }
    if ($packet !== []) {
        yield $packet;
    }
}
assert(iterator_to_array(chunks([1, 2, 3, 4, 5], 2)) === [[1, 2], [3, 4], [5]]);

echo "All checks passed.\n";
