<?php

declare(strict_types=1);

function shippingCost(int $total, string $country): int
{
    if ($total >= 50_00) {
        return 0;
    }

    return $country === 'IN' ? 4_00 : 12_00;
}

function check(string $what, mixed $actual, mixed $expected): void
{
    echo $actual === $expected ? "ok    $what\n" : "WRONG $what: " . json_encode($actual) . ' instead of ' . json_encode($expected) . "\n";
}

check('a small order in India', shippingCost(10_00, 'IN'), 4_00);
check('a small order abroad', shippingCost(10_00, 'DE'), 12_00);
check('just below the limit', shippingCost(49_99, 'IN'), 4_00);
check('exactly the limit', shippingCost(50_00, 'IN'), 0);
check('nothing in the basket', shippingCost(0, 'IN'), 0);
