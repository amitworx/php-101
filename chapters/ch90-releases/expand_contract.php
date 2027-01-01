<?php

declare(strict_types=1);

final class Customers
{
    public function __construct(private readonly PDO $pdo, private readonly string $release) {}

    public function add(string $name): void
    {
        $columns = match ($this->release) {
            'old' => ['name'],
            'expand', 'switch' => ['name', 'full_name'],
            'contract' => ['full_name'],
        };
        $marks = implode(', ', array_fill(0, count($columns), '?'));
        $this->pdo->prepare('INSERT INTO customers (' . implode(', ', $columns) . ") VALUES ($marks)")
            ->execute(array_fill(0, count($columns), $name));
    }

    public function names(): string
    {
        $column = in_array($this->release, ['old', 'expand'], true) ? 'name' : 'full_name';

        return implode(', ', $this->pdo->query("SELECT COALESCE($column, '???') FROM customers ORDER BY id")->fetchAll(PDO::FETCH_COLUMN));
    }
}

$pdo = new PDO('sqlite::memory:');
$pdo->exec('CREATE TABLE customers (id INTEGER PRIMARY KEY, name TEXT)');
new Customers($pdo, 'old')->add('Asha');

$pdo->exec('ALTER TABLE customers ADD COLUMN full_name TEXT');
new Customers($pdo, 'expand')->add('Ben');
new Customers($pdo, 'old')->add('Cleo'); // an old server is still running
echo 'Old and new side by side: ', new Customers($pdo, 'old')->names(), ' | ', new Customers($pdo, 'expand')->names(), "\n";
echo 'Switched too early:       ', new Customers($pdo, 'switch')->names(), "\n";

$pdo->exec('UPDATE customers SET full_name = name WHERE full_name IS NULL');
echo 'After filling:            ', new Customers($pdo, 'switch')->names(), "\n";
echo 'Going back is possible:   ', new Customers($pdo, 'expand')->names(), "\n";

$pdo->exec('ALTER TABLE customers DROP COLUMN name');
new Customers($pdo, 'contract')->add('Dev');
echo 'At the end:               ', new Customers($pdo, 'contract')->names(), "\n";
