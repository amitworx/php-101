<?php

declare(strict_types=1);

final readonly class Product
{
    public function __construct(public int $id, public string $name, public int $price) {}
}

$pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$pdo->exec("CREATE TABLE products (id INTEGER PRIMARY KEY, name TEXT, price INTEGER) STRICT;
    INSERT INTO products (name, price) VALUES ('Lamp', 799), ('Desk', 4500), ('Mug', 250)");

$one = $pdo->prepare('SELECT * FROM products WHERE id = ?');
$one->execute([2]);
echo json_encode($one->fetch()), "\n";
$one->execute([99]);
var_dump($one->fetch());

echo implode(', ', $pdo->query('SELECT name FROM products')->fetchAll(PDO::FETCH_COLUMN)), "\n";
echo json_encode($pdo->query('SELECT name, price FROM products')->fetchAll(PDO::FETCH_KEY_PAIR)), "\n";

$products = array_map(
    fn (array $row): Product => new Product(...$row),
    $pdo->query('SELECT id, name, price FROM products')->fetchAll(),
);
echo $products[0]->name, ' costs ', $products[0]->price, "\n";

foreach ($pdo->query('SELECT name, price FROM products ORDER BY price') as $row) {
    echo "- {$row['name']}\n";
}
