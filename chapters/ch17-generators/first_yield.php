<?php

declare(strict_types=1);

/** @return list<int> */
function allSquares(int $upTo): array
{
    $squares = [];
    for ($i = 1; $i <= $upTo; $i++) {
        $squares[] = $i * $i;
    }

    return $squares;
}

/** @return Generator<int> */
function squares(int $upTo): Generator
{
    for ($i = 1; $i <= $upTo; $i++) {
        yield $i * $i;
    }
}

foreach (squares(4) as $square) {
    echo $square, ' ';
}
echo "\n", count(allSquares(4)), " squares in the array\n";
