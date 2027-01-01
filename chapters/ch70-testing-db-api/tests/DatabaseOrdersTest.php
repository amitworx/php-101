<?php

declare(strict_types=1);

require_once __DIR__ . '/OrdersContract.php';

final class DatabaseOrdersTest extends OrdersContract
{
    protected function orders(): Orders
    {
        $this->pdo->exec("INSERT OR REPLACE INTO orders VALUES (1, 7, 250, 'open')");

        return new SqlOrders($this->pdo);
    }
}
