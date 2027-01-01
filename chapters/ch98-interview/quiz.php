<?php

declare(strict_types=1);

// 1
$a = ['1' => 'one', 1 => 'uno', '01' => 'eins'];
echo count($a), ' ', $a[1], "\n";

// 2
$numbers = [1, 2, 3];
foreach ($numbers as &$number) {
    $number *= 2;
}
foreach ($numbers as $number) {
}
echo implode(', ', $numbers), "\n";

// 3
function counter(): int
{
    static $count = 0;

    return ++$count;
}
counter();
counter();
echo counter(), "\n";

// 4
$price = 0.1 + 0.2;
var_dump($price === 0.3);

// 5
$x = 5;
$double = fn (): int => $x *= 2;
echo $double(), ' ', $x, "\n";

// 6
echo null ?? 'a', false ?: 'b', '0' ?: 'c', "\n";
