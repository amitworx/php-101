<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Sql.php';
require __DIR__ . '/shop.php';

$db = new Sql();
createShop($db);

echo "Who ordered what?\n";
$db->show('
    SELECT o.id AS "order", c.name, p.name AS product, l.quantity
    FROM orders o
    JOIN customers c ON c.id = o.customer_id
    JOIN order_lines l ON l.order_id = o.id
    JOIN products p ON p.id = l.product_id
    ORDER BY o.id, p.name
');

echo "How much has each customer spent?\n";
$db->show('
    SELECT c.name, COUNT(DISTINCT o.id) AS orders, COALESCE(SUM(l.quantity * l.price), 0) AS spent
    FROM customers c
    LEFT JOIN orders o ON o.customer_id = c.id
    LEFT JOIN order_lines l ON l.order_id = o.id
    GROUP BY c.id, c.name
    ORDER BY spent DESC
');

echo "Which cities have more than one customer?\n";
$db->show('SELECT city, COUNT(*) AS people FROM customers GROUP BY city HAVING COUNT(*) > 1');
