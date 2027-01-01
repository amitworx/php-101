<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

interface PriceList
{
    public function priceOf(string $product): int;
}

final readonly class Invoice
{
    public function __construct(private PriceList $prices) {}

    /** @param list<string> $products */
    public function total(array $products): int
    {
        // Somebody made this faster: each price is now looked up only once.
        $sum = 0;
        foreach (array_count_values($products) as $product => $pieces) {
            $sum += $pieces * $this->prices->priceOf($product);
        }

        return $sum;
    }
}

final class BrittleTest extends TestCase
{
    public function testBrittle(): void
    {
        $prices = $this->createMock(PriceList::class);
        $prices->expects($this->exactly(3))->method('priceOf')->willReturn(100);

        self::assertSame(300, new Invoice($prices)->total(['Mug', 'Mug', 'Lamp']));
    }

    public function testRobust(): void
    {
        $prices = self::createStub(PriceList::class);
        $prices->method('priceOf')->willReturn(100);

        self::assertSame(300, new Invoice($prices)->total(['Mug', 'Mug', 'Lamp']));
    }
}
