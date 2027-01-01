<?php

declare(strict_types=1);

/** @return list<int> what each person pays, in paise */
function splitBill(int $total, int $people): array
{
    if ($people < 1) {
        throw new InvalidArgumentException('At least one person has to pay.');
    }

    $share = intdiv($total, $people);
    $left = $total % $people;

    $shares = array_fill(0, $people, $share);
    for ($i = 0; $i < $left; $i++) {
        $shares[$i]++;
    }

    return $shares;
}

function asRupees(int $paise): string
{
    return '₹' . number_format($paise / 100, 2);
}

foreach (splitBill(100000, 3) as $share) {
    echo asRupees($share), "\n";
}
