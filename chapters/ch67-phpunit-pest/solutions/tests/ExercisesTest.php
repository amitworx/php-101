<?php

declare(strict_types=1);

require_once __DIR__ . '/../../src/Basket.php';

use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;

final class ExercisesTest extends TestCase
{
    public function testTwoProductsAreAdded(): void
    {
        $basket = new Basket();
        $basket->add('Lamp', 7_99);
        $basket->add('Mug', 2_50, 2);

        self::assertSame(12_99, $basket->total());
    }

    #[TestWith([2023, false])]
    #[TestWith([2024, true])]
    #[TestWith([2100, false])]
    #[TestWith([2000, true])]
    public function testLeapYears(int $year, bool $expected): void
    {
        $isLeapYear = $year % 400 === 0 || ($year % 4 === 0 && $year % 100 !== 0);

        self::assertSame($expected, $isLeapYear);
    }

    public function testTooLargeWithdrawalChangesNothing(): void
    {
        $account = new class {
            public private(set) int $balance = 100;

            public function withdraw(int $amount): void
            {
                $this->balance = $amount <= $this->balance
                    ? $this->balance - $amount
                    : throw new DomainException('Not enough money.');
            }
        };

        try {
            $account->withdraw(500);
            self::fail('There should have been an exception.');
        } catch (DomainException) {
            self::assertSame(100, $account->balance);
        }
    }
}
