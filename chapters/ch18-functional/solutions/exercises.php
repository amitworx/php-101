<?php

declare(strict_types=1);

// 1. The hour comes in as a parameter.
function greeting(int $hour): string
{
    return $hour < 12 ? 'Good morning' : 'Good day';
}
assert(greeting(8) === 'Good morning' && greeting(15) === 'Good day');

// 2. Filter gives a new array, and array_values tidies the keys.
function withoutItem(array $list, string $item): array
{
    return array_values(array_filter($list, fn (string $x): bool => $x !== $item));
}
$fruit = ['fig', 'kiwi', 'fig', 'pear'];
assert(withoutItem($fruit, 'fig') === ['kiwi', 'pear']);
assert(count($fruit) === 4);

// 3. Call the rule and turn the answer around.
function not(callable $rule): Closure
{
    return fn (mixed ...$arguments): bool => !$rule(...$arguments);
}
$isEven = fn (int $n): bool => $n % 2 === 0;
assert(array_values(array_filter([1, 2, 3], not($isEven))) === [1, 3]);

// 4. Measure, report, and hand on the result.
function timed(callable $work, callable $report): Closure
{
    return function (mixed ...$arguments) use ($work, $report): mixed {
        $start = hrtime(true);
        try {
            return $work(...$arguments);
        } finally {
            $report((hrtime(true) - $start) / 1_000_000);
        }
    };
}
$times = [];
$sum = timed(array_sum(...), function (float $ms) use (&$times): void { $times[] = $ms; });
assert($sum([1, 2, 3]) === 6 && count($times) === 1 && $times[0] >= 0);

echo "All checks passed.\n";
