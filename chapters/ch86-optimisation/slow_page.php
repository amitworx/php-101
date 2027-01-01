<?php

// Output varies from run to run.
declare(strict_types=1);

require __DIR__ . '/src/Stopwatch.php';

$pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$pdo->exec('CREATE TABLE products (id INTEGER PRIMARY KEY, name TEXT); CREATE TABLE reviews (product_id INTEGER, stars INTEGER)');
$pdo->exec("WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i + 1 FROM n WHERE i < 200) INSERT INTO products SELECT i, 'Product ' || i FROM n");
$pdo->exec('WITH RECURSIVE n(i) AS (SELECT 1 UNION ALL SELECT i + 1 FROM n WHERE i < 20000) INSERT INTO reviews SELECT i % 200 + 1, i % 5 + 1 FROM n');

$watch = new Stopwatch();
$html = '';
$products = $watch->measure('products', fn (): array => $pdo->query('SELECT * FROM products')->fetchAll());
foreach ($products as $product) {
    $stars = $watch->measure('reviews', function () use ($pdo, $product): float {
        $query = $pdo->prepare('SELECT AVG(stars) FROM reviews WHERE product_id = ?');
        $query->execute([$product['id']]);

        return (float) $query->fetchColumn();
    });
    $html .= $watch->measure('html', fn (): string => "<li>{$product['name']}: $stars</li>");
}
echo $watch->report();
