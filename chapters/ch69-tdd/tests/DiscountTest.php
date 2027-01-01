<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

/** @param list<int> $percents */
function priceAfter(int $price, array $percents): int
{
    // It used to be: $price - $price * array_sum($percents) / 100
    foreach ($percents as $percent) {
        $price -= intdiv($price * $percent, 100);
    }

    return $price;
}

final class DiscountTest extends TestCase
{
    /** Ticket 412: with three vouchers, the customer got money back. */
    public function testSeveralVouchersNeverGoBelowZero(): void
    {
        self::assertSame(100, priceAfter(1000, [50, 50, 60]));
    }

    public function testOneVoucher(): void
    {
        self::assertSame(900, priceAfter(1000, [10]));
    }
}
