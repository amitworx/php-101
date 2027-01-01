<?php

declare(strict_types=1);

function naturals(): Generator
{
    for ($n = 1; ; $n++) {
        yield $n;
    }
}

function only(iterable $items, callable $rule): Generator
{
    foreach ($items as $item) {
        if ($rule($item)) {
            yield $item;
        }
    }
}

function take(iterable $items, int $count): Generator
{
    if ($count < 1) {
        return;
    }
    foreach ($items as $item) {
        yield $item;
        if (--$count === 0) {
            return;
        }
    }
}

$sevens = only(naturals(), fn (int $n): bool => $n % 7 === 0);

foreach (take($sevens, 5) as $number) {
    echo $number, ' ';
}
echo "\n";
