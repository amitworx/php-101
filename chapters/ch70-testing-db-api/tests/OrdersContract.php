<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/DatabaseTestCase.php';

final class OrdersInMemory implements Orders
{
    /** @param array<int, array{user_id: int, total: int, status: string}> $rows */
    public function __construct(private array $rows = []) {}

    public function openTotal(int $userId): int
    {
        $open = array_filter($this->rows, fn (array $r): bool => $r['user_id'] === $userId && $r['status'] === 'open');

        return array_sum(array_column($open, 'total'));
    }

    public function close(int $orderId): bool
    {
        if (($this->rows[$orderId]['status'] ?? null) !== 'open') {
            return false;
        }
        $this->rows[$orderId]['status'] = 'closed';

        return true;
    }
}

abstract class OrdersContract extends DatabaseTestCase
{
    /** One open order with the ID 1 for user 7, and a total of 250 */
    abstract protected function orders(): Orders;

    public function testKnowsTheOpenTotal(): void
    {
        self::assertSame(250, $this->orders()->openTotal(7));
        self::assertSame(0, $this->orders()->openTotal(8));
    }

    public function testClosedOrdersNoLongerCount(): void
    {
        $orders = $this->orders();

        self::assertTrue($orders->close(1));
        self::assertSame(0, $orders->openTotal(7));
    }

    public function testUnknownOrdersCantBeClosed(): void
    {
        self::assertFalse($this->orders()->close(999));
    }
}
