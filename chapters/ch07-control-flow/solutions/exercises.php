<?php

declare(strict_types=1);

// 1. default catches everything else.
$word = fn (int $stars): string => match ($stars) {
    1 => 'terrible',
    2 => 'poor',
    3 => 'okay',
    4 => 'good',
    5 => 'great',
    default => 'unknown',
};
assert($word(4) === 'good' && $word(9) === 'unknown');

// 2. The case for both must come first.
$lines = [];
for ($i = 1; $i <= 15; $i++) {
    $lines[] = match (true) {
        $i % 15 === 0 => 'FizzBuzz',
        $i % 3 === 0 => 'Fizz',
        $i % 5 === 0 => 'Buzz',
        default => (string) $i,
    };
}
assert($lines[2] === 'Fizz' && $lines[4] === 'Buzz');
assert($lines[14] === 'FizzBuzz' && $lines[0] === '1');

// 3. With a loop, and with a ready-made function.
$sum = 0;
for ($i = 1; $i <= 100; $i++) {
    $sum += $i;
}
assert($sum === 5050 && array_sum(range(1, 100)) === 5050);

// 4. A loop that ends with break.
$number = 1001;
while (true) {
    if ($number % 7 === 0 && $number % 11 === 0) {
        break;
    }
    $number++;
}
assert($number === 1001); // Lucky: 1001 = 7 x 11 x 13.

echo "All checks passed.\n";
