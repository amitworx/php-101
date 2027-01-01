<?php

declare(strict_types=1);

$fruit = 'mango';
$order = ['item' => 'lamp', 'price' => 799];

echo "Three {$fruit}es, please.\n";
echo "One {$order['item']} for {$order['price']} rupees.\n";
echo 'Total: ' . $order['price'] * 2 . " rupees\n";
