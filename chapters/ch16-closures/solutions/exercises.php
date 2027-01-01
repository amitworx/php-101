<?php

declare(strict_types=1);

// 1. The spaceship compares the lengths.
$fruit = ['banana', 'fig', 'apple'];
usort($fruit, fn (string $a, string $b): int => strlen($a) <=> strlen($b));
assert($fruit === ['fig', 'apple', 'banana']);

// 2. The inner function remembers $by.
function multiplier(int $by): Closure
{
    return fn (int $n): int => $n * $by;
}
assert(multiplier(3)(5) === 15);

// 3. The closure changes the outer variable, so capture it with &.
function twice(callable $work): void
{
    $work();
    $work();
}
$count = 0;
twice(function () use (&$count): void { $count++; });
assert($count === 2);

// 4. Feed each step with the result of the one before.
function pipeline(callable ...$steps): Closure
{
    return function (mixed $value) use ($steps): mixed {
        foreach ($steps as $step) {
            $value = $step($value);
        }

        return $value;
    };
}
assert(pipeline(trim(...), strrev(...), strtoupper(...))(' abc ') === 'CBA');

// 5. The long form doesn't see $discount. Add: use ($discount).
$discount = 5;
$f = function (int $p) use ($discount): int { return $p - $discount; };
assert($f(20) === 15);

echo "All checks passed.\n";
