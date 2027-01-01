<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/Checkout.php';

use PHPUnit\Framework\TestCase;

/** A fake: it really works, but only in memory. */
final class OrdersInMemory implements Orders
{
    /** @var array<string, int> */
    private array $orders = [];

    public function save(string $receipt, int $amount): void
    {
        $this->orders[$receipt] = $amount;
    }

    public function all(): array
    {
        return $this->orders;
    }
}

final class CheckoutTest extends TestCase
{
    public function testPaidOrderIsSavedAndConfirmed(): void
    {
        $bank = self::createStub(Bank::class);
        $bank->method('charge')->willReturn('R-1');
        $mailer = $this->createMock(Mailer::class);
        $mailer->expects($this->once())->method('send')->with('asha@example.com', 'Thank you! Receipt R-1');
        $orders = new OrdersInMemory();

        $paid = new Checkout($bank, $mailer, $orders)->pay('asha@example.com', 'card-1', 79900);

        self::assertTrue($paid);
        self::assertSame(['R-1' => 79900], $orders->all());
    }

    public function testRefusedCardSavesNothing(): void
    {
        $bank = self::createStub(Bank::class);
        $bank->method('charge')->willThrowException(new CardRefused());
        $orders = new OrdersInMemory();

        $paid = new Checkout($bank, self::createStub(Mailer::class), $orders)->pay('asha@example.com', 'card-1', 79900);

        self::assertFalse($paid);
        self::assertSame([], $orders->all());
    }
}
