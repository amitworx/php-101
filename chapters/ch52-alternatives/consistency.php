<?php

// Needs Redis
declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';

final readonly class Prices
{
    public function __construct(private PDO $pdo, private Predis\Client $redis) {}

    public function get(int $id): int
    {
        $cached = $this->redis->get("price:$id");
        if ($cached !== null) {
            return (int) $cached;
        }
        $query = $this->pdo->prepare('SELECT price FROM products WHERE id = ?');
        $query->execute([$id]);
        $price = (int) $query->fetchColumn();
        $this->redis->set("price:$id", $price, 'EX', 300);

        return $price;
    }

    public function change(int $id, int $price): void
    {
        $this->pdo->prepare('UPDATE products SET price = ? WHERE id = ?')->execute([$price, $id]);
        $this->redis->del("price:$id");
    }
}

$pdo = new PDO('sqlite::memory:');
$pdo->exec('CREATE TABLE products (id INTEGER PRIMARY KEY, price INTEGER); INSERT INTO products VALUES (1, 799)');
$redis = new Predis\Client(['host' => '127.0.0.1', 'port' => 6391], ['prefix' => 'prices:' . getmypid() . ':']);
$prices = new Prices($pdo, $redis);

echo $prices->get(1), "\n";
$pdo->exec('UPDATE products SET price = 699 WHERE id = 1'); // behind our back
echo $prices->get(1), " (an old copy)\n";
$prices->change(1, 649);
echo $prices->get(1), "\n";
$redis->del('price:1');
