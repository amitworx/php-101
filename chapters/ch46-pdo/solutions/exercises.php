<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
$pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY, email TEXT UNIQUE);
    CREATE TABLE products (id INTEGER PRIMARY KEY, name TEXT)');

// 1. fetch() says false, and ?: turns that into null.
/** @return array<string, mixed>|null */
function findByEmail(PDO $pdo, string $email): ?array
{
    $query = $pdo->prepare('SELECT id, email FROM users WHERE email = ?');
    $query->execute([$email]);

    return $query->fetch() ?: null;
}

// 2. Names are checked against our rules, and values go through placeholders.
/** @param array<string, scalar|null> $row */
function insertRow(PDO $pdo, string $table, array $row): int
{
    if (!in_array($table, ['users', 'products'], true)) {
        throw new InvalidArgumentException("Unknown table \"$table\".");
    }
    foreach (array_keys($row) as $column) {
        if (preg_match('/^[a-z_]+$/D', (string) $column) !== 1) {
            throw new InvalidArgumentException("Bad column \"$column\".");
        }
    }
    $columns = implode(', ', array_keys($row));
    $marks = implode(', ', array_fill(0, count($row), '?'));
    $pdo->prepare("INSERT INTO $table ($columns) VALUES ($marks)")->execute(array_values($row));

    return (int) $pdo->lastInsertId();
}
assert(findByEmail($pdo, 'a@b.example') === null);
assert(insertRow($pdo, 'users', ['email' => 'a@b.example']) === 1);
assert(findByEmail($pdo, 'a@b.example')['id'] === 1);
try {
    insertRow($pdo, 'users; DROP TABLE users', ['email' => 'x']);
    assert(false);
} catch (InvalidArgumentException) {
    assert(findByEmail($pdo, 'a@b.example') !== null);
}

// 3. Disguise the special characters, and tell the database how.
/** @return list<string> */
function search(PDO $pdo, string $words): array
{
    $query = $pdo->prepare("SELECT name FROM products WHERE name LIKE ? ESCAPE '!' ORDER BY name");
    $query->execute(['%' . strtr($words, ['!' => '!!', '%' => '!%', '_' => '!_']) . '%']);

    return $query->fetchAll(PDO::FETCH_COLUMN);
}
foreach (['100% cotton shirt', '1000 pins', 'Desk lamp', 'Lampshade'] as $name) {
    insertRow($pdo, 'products', ['name' => $name]);
}
assert(search($pdo, '100%') === ['100% cotton shirt']);
assert(search($pdo, 'lamp') === ['Desk lamp', 'Lampshade']);

// 4. One row at a time.
/** @return Generator<int, array<string, mixed>> */
function rows(PDOStatement $query): Generator
{
    while (($row = $query->fetch()) !== false) {
        yield $row;
    }
}
$names = [];
foreach (rows($pdo->query('SELECT name FROM products ORDER BY id')) as $row) {
    $names[] = $row['name'];
}
assert(count($names) === 4 && $names[3] === 'Lampshade');

echo "All checks passed.\n";
