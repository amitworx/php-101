<?php

// Needs PostgreSQL
declare(strict_types=1);

require __DIR__ . '/../../tools/postgres.php';
require __DIR__ . '/../../tools/Sql.php';

$pdo = postgres();
$db = new Sql($pdo);
$db->run('CREATE TABLE products (
    id      integer GENERATED ALWAYS AS IDENTITY PRIMARY KEY,
    name    text    NOT NULL,
    price   integer NOT NULL,
    details jsonb   NOT NULL DEFAULT \'{}\'
)');
$db->run('CREATE INDEX products_details ON products USING gin (details)');

$insert = $pdo->prepare('INSERT INTO products (name, price, details) VALUES (?, ?, ?)');
$insert->execute(['Lamp', 799, json_encode(['watts' => 9, 'socket' => 'E27', 'colors' => ['red', 'white']])]);
$insert->execute(['T-shirt', 499, json_encode(['size' => 'M', 'colors' => ['red']])]);
$insert->execute(['Notebook', 120, json_encode(['pages' => 96])]);

$db->show("SELECT name, details->>'socket' AS socket FROM products WHERE (details->>'watts')::int < 20");
$db->show("SELECT name FROM products WHERE details @> '{\"colors\": [\"red\"]}' ORDER BY name");
