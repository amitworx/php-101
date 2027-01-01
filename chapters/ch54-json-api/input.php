<?php

declare(strict_types=1);

require __DIR__ . '/src/NewOrder.php';

$order = NewOrder::fromJson('{"email": "asha@example.com", "lines": [{"product_id": 3, "quantity": 2}]}');
echo $order->email, ' orders ', $order->lines[0]->quantity, " pieces\n\n";

try {
    NewOrder::fromJson('{"email": "asha", "lines": [{"product_id": 3, "quantity": 2}, {"product_id": "4", "quantity": 0}]}');
} catch (InvalidInput $problem) {
    print_r($problem->errors);
}
