<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/parking.php';

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class ParkingTest extends TestCase
{
    #[DataProvider('examples')]
    public function testFee(int $minutes, int $expected): void
    {
        self::assertSame($expected, parkingFee($minutes));
    }

    /** @return iterable<string, array{int, int}> */
    public static function examples(): iterable
    {
        yield '20 minutes are free' => [20, 0];
        yield '30 minutes are free' => [30, 0];
        yield '31 minutes' => [31, 40];
        yield 'exactly one hour' => [60, 40];
        yield 'one minute more' => [61, 80];
        yield '10 hours reach the limit' => [600, 300];
        yield 'exactly one day' => [1440, 300];
        yield 'a day and an hour' => [1500, 340];
        yield 'a day and ten minutes' => [1450, 340];
    }

    public function testNegativeTimesAreRefused(): void
    {
        $this->expectException(InvalidArgumentException::class);

        parkingFee(-1);
    }
}
