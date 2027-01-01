<?php

declare(strict_types=1);

require_once __DIR__ . '/OrdersContract.php';

final class InMemoryOrdersTest extends OrdersContract
{
    protected function orders(): Orders
    {
        return new OrdersInMemory([1 => ['user_id' => 7, 'total' => 250, 'status' => 'open']]);
    }
}
