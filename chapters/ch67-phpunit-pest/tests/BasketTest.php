<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Basket.php';

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

final class BasketTest extends TestCase
{
    private Basket $basket;

    protected function setUp(): void
    {
        $this->basket = new Basket();
    }

    #[Test]
    public function a_new_basket_is_empty(): void
    {
        self::assertSame(0, $this->basket->total());
        self::assertSame([], $this->basket->products());
    }

    #[Test]
    public function the_same_product_twice_is_one_line(): void
    {
        $this->basket->add('Lamp', 7_99);
        $this->basket->add('Lamp', 7_99, 2);

        self::assertSame(['Lamp'], $this->basket->products());
        self::assertSame(23_97, $this->basket->total());
    }

    #[Test]
    #[DataProvider('totals')]
    public function large_orders_get_ten_percent_off(int $price, int $expected): void
    {
        $this->basket->add('Desk', $price);

        self::assertSame($expected, $this->basket->total());
    }

    /** @return iterable<string, array{int, int}> */
    public static function totals(): iterable
    {
        yield 'just below the limit' => [99_99, 99_99];
        yield 'exactly the limit' => [100_00, 90_00];
        yield 'well above' => [200_00, 180_00];
    }

    #[Test]
    public function zero_pieces_are_refused(): void
    {
        $this->expectException(InvalidArgumentException::class);
        $this->expectExceptionMessage('at least 1, not 0');

        $this->basket->add('Mug', 2_50, 0);
    }
}
