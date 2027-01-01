<?php

declare(strict_types=1);

// 1.
function celsiusToFahrenheit(float $celsius): float
{
    return $celsius * 9 / 5 + 32;
}
assert(celsiusToFahrenheit(100) === 212.0 && celsiusToFahrenheit(0) === 32.0);

// 2.
function greet(string $name, string $greeting = 'Hello'): string
{
    return "$greeting, $name!";
}
assert(greet('Ila') === 'Hello, Ila!');
assert(greet('Ila', greeting: 'Namaste') === 'Namaste, Ila!');

// 3. The first one wins when two are equally long.
function longest(string ...$words): string
{
    $best = '';
    foreach ($words as $word) {
        if (mb_strlen($word) > mb_strlen($best)) {
            $best = $word;
        }
    }

    return $best;
}
assert(longest('fig', 'banana', 'kiwi') === 'banana' && longest() === '');

// 4. It stops at zero.
function countdown(int $from): string
{
    return $from < 1 ? 'Go!' : $from . ' ' . countdown($from - 1);
}
assert(countdown(3) === '3 2 1 Go!');

// 5. 500 is 4 x 125, and 502 would leave two people with one paisa more.
function splitBill(int $total, int $people): array
{
    $shares = array_fill(0, $people, intdiv($total, $people));
    for ($i = 0; $i < $total % $people; $i++) {
        $shares[$i]++;
    }

    return $shares;
}
assert(splitBill(500, 4) === [125, 125, 125, 125]);
assert(splitBill(502, 4) === [126, 126, 125, 125]);
assert(array_sum(splitBill(502, 4)) === 502);

echo "All checks passed.\n";
