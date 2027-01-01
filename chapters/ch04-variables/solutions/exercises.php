<?php

// 1. 50 - 18 + 25
$money = 50;
$money -= 18;
$money += 25;
assert($money === 57);

// 2. A name instead of a mystery number.
const MINUTES_PER_DAY = 24 * 60;
assert(MINUTES_PER_DAY * 7 === 10080);

// 3. The short way.
$a = 1;
$b = 2;
[$a, $b] = [$b, $a];
assert($a === 2 && $b === 1);

// 4. It prints 5. $y is a copy, so changing it leaves $x alone.
$x = 5;
$y = $x;
$y++;
assert($x === 5 && $y === 6);

// 5. A static variable keeps its value between calls.
function nextTicket(): int
{
    static $number = 0;

    return ++$number;
}
assert(nextTicket() === 1 && nextTicket() === 2 && nextTicket() === 3);

echo "All checks passed.\n";
