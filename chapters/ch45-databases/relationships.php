<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Sql.php';
require __DIR__ . '/shop.php';

$db = new Sql();
createShop($db);

$db->show('SELECT * FROM orders');
$db->attempt('INSERT INTO orders (customer_id, placed_on) VALUES (99, \'2027-01-15\')');
$db->attempt('DELETE FROM customers WHERE id = 1');
