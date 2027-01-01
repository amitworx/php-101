<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$pdo->exec('CREATE TABLE products (id INTEGER PRIMARY KEY, name TEXT, price INTEGER, color TEXT) STRICT');

$insert = $pdo->prepare('INSERT INTO products (name, price, color) VALUES (:name, :price, :color)');
foreach ([['Lamp', 799, 'red'], ['Desk', 4500, 'oak'], ['Mug', 250, null]] as [$name, $price, $color]) {
    $insert->execute(['name' => $name, 'price' => $price, 'color' => $color]);
}
echo 'The last one has the id ', $pdo->lastInsertId(), "\n";

$query = $pdo->prepare('SELECT name, price FROM products WHERE price BETWEEN :low AND :high ORDER BY price LIMIT :n');
$query->bindValue('low', 200, PDO::PARAM_INT);
$query->bindValue('high', 1000, PDO::PARAM_INT);
$query->bindValue('n', 5, PDO::PARAM_INT);
$query->execute();
echo json_encode($query->fetchAll()), "\n";

$update = $pdo->prepare('UPDATE products SET price = price - 50 WHERE price > ?');
$update->execute([500]);
echo $update->rowCount(), " products are cheaper now\n";
