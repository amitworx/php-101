<?php

declare(strict_types=1);

final readonly class Retention
{
    private const array RULES = [
        'carts' => [30, 'DELETE FROM carts WHERE id IN (SELECT id FROM carts WHERE created_at < ? LIMIT 1000)'],
        'logins' => [90, 'DELETE FROM logins WHERE id IN (SELECT id FROM logins WHERE created_at < ? LIMIT 1000)'],
        'orders' => [3650, "UPDATE orders SET name = 'deleted', email = NULL WHERE id IN
            (SELECT id FROM orders WHERE created_at < ? AND email IS NOT NULL LIMIT 1000)"],
    ];

    public function __construct(private PDO $pdo) {}

    /** @return array<string, int> */
    public function run(DateTimeImmutable $today): array
    {
        $report = [];
        foreach (self::RULES as $name => [$days, $sql]) {
            $query = $this->pdo->prepare($sql);
            $report[$name] = 0;
            do {
                $query->execute([$today->modify("-$days days")->format('Y-m-d')]);
                $report[$name] += $query->rowCount();
            } while ($query->rowCount() > 0);
        }

        return $report;
    }
}

$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE carts (id INTEGER PRIMARY KEY, created_at TEXT);
    CREATE TABLE logins (id INTEGER PRIMARY KEY, created_at TEXT);
    CREATE TABLE orders (id INTEGER PRIMARY KEY, name TEXT, email TEXT, total INTEGER, created_at TEXT);
    INSERT INTO carts (created_at) VALUES ('2026-10-01'), ('2026-11-01'), ('2027-01-10');
    INSERT INTO logins (created_at) VALUES ('2026-01-01'), ('2027-01-10');
    INSERT INTO orders (name, email, total, created_at) VALUES ('Old', 'old@example.com', 500, '2015-05-05'), ('New', 'new@example.com', 700, '2026-05-05')");

echo json_encode(new Retention($pdo)->run(new DateTimeImmutable('2027-01-15'))), "\n";
echo json_encode($pdo->query('SELECT name, total FROM orders')->fetchAll(PDO::FETCH_KEY_PAIR)), "\n";
