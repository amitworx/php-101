<?php

declare(strict_types=1);

$count = 0;
$visit = function () use (&$count): void {
    $count++;
};

$visit();
$visit();
echo "Visits: $count\n";

function makeCounter(): Closure
{
    $count = 0;

    return function () use (&$count): int {
        return ++$count;
    };
}

$a = makeCounter();
$b = makeCounter();
echo $a(), $a(), $a(), ' ', $b(), "\n";
