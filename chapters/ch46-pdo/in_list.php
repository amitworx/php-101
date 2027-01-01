<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE products (id INTEGER PRIMARY KEY, name TEXT);
    INSERT INTO products (name) VALUES ('Lamp'), ('Desk'), ('Mug'), ('Chair')");

$ids = [1, 3, 4];
$marks = implode(', ', array_fill(0, count($ids), '?'));
$query = $pdo->prepare("SELECT name FROM products WHERE id IN ($marks) ORDER BY id");
$query->execute($ids);

echo $marks, ' => ', implode(', ', $query->fetchAll(PDO::FETCH_COLUMN)), "\n";
