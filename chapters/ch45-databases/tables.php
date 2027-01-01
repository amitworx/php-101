<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Sql.php';

$db = new Sql();

$db->run('CREATE TABLE products (
    id    INTEGER PRIMARY KEY,
    name  TEXT    NOT NULL,
    price INTEGER NOT NULL,
    color TEXT
) STRICT');

$db->run("INSERT INTO products (name, price, color) VALUES
    ('Lamp', 799, 'red'),
    ('Desk', 4500, 'oak'),
    ('Mug', 250, NULL)");

$db->show('SELECT * FROM products');
$db->show('SELECT name, price FROM products WHERE price < 1000 ORDER BY price');
