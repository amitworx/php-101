<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Sql.php';
require __DIR__ . '/shop.php';

$db = new Sql();
createShop($db);

$db->run('UPDATE products SET price = price + 50 WHERE name = \'Mug\'');
$db->run('DELETE FROM orders WHERE id = 1');

$db->show('SELECT name, price FROM products');
$db->show('SELECT COUNT(*) AS lines_left FROM order_lines');
