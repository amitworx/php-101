<?php

declare(strict_types=1);

require_once __DIR__ . '/../src/DatabaseTestCase.php';

final class SqlOrdersTest extends DatabaseTestCase
{
    public function testAddsOnlyOwnOpenOrders(): void
    {
        $asha = aUser($this->pdo);
        anOrder($this->pdo, user_id: $asha, total: 300);
        anOrder($this->pdo, user_id: $asha, total: 200);
        anOrder($this->pdo, user_id: $asha, total: 9000, status: 'closed');
        anOrder($this->pdo, total: 7000); // somebody else's

        self::assertSame(500, new SqlOrders($this->pdo)->openTotal($asha));
    }

    public function testClosesOnlyOnce(): void
    {
        $order = anOrder($this->pdo);
        $orders = new SqlOrders($this->pdo);

        self::assertTrue($orders->close($order));
        self::assertFalse($orders->close($order));
    }

    public function testStartsEmpty(): void
    {
        self::assertSame(0, (int) $this->pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn());
    }
}
