<?php

declare(strict_types=1);

require __DIR__ . '/../src/Migrator.php';

$pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
new Migrator($pdo, __DIR__ . '/../migrations')->up();

// 1. The CHECK guards the stars. The index helps with "the newest reviews of this customer".
$reviews = [
    'up' => 'CREATE TABLE reviews (
        id          INTEGER PRIMARY KEY,
        customer_id INTEGER NOT NULL REFERENCES customers (id) ON DELETE CASCADE,
        stars       INTEGER NOT NULL CHECK (stars BETWEEN 1 AND 5),
        text        TEXT NOT NULL,
        written_at  TEXT NOT NULL
    ) STRICT;
    CREATE INDEX reviews_by_customer ON reviews (customer_id, written_at)',
    'down' => 'DROP TABLE reviews',
];
$pdo->exec($reviews['up']);
try {
    $pdo->exec("INSERT INTO reviews (customer_id, stars, text, written_at) VALUES (1, 6, 'x', '2027-01-15')");
    assert(false);
} catch (PDOException $problem) {
    assert(str_contains($problem->getMessage(), 'CHECK'));
}
$pdo->exec($reviews['down']);

// 2. a) CASCADE  b) RESTRICT  c) SET NULL

// 3. All the files, without those in the table.
/** @return list<string> */
function pending(PDO $pdo, string $folder): array
{
    $all = array_map(fn (string $file): string => basename($file, '.php'), glob("$folder/*.php"));
    $done = $pdo->query('SELECT name FROM migrations')->fetchAll(PDO::FETCH_COLUMN);

    return array_values(array_diff($all, $done));
}
assert(pending($pdo, __DIR__ . '/../migrations') === []);
$pdo->exec("DELETE FROM migrations WHERE name LIKE '%phone%'");
assert(pending($pdo, __DIR__ . '/../migrations') === ['20270112_1030_add_phone_to_customers']);

// 4. a), c) and d). For b), the index is sorted the wrong way.
$pdo->exec('CREATE TABLE people (id INTEGER PRIMARY KEY, city TEXT, name TEXT, age INTEGER);
    CREATE INDEX people_by_city ON people (city, name)');
$helps = fn (string $rest): bool => str_contains(
    json_encode($pdo->query("EXPLAIN QUERY PLAN SELECT * FROM people WHERE $rest")->fetchAll()),
    'SEARCH',
);
assert($helps("city = 'Pune'") && !$helps("name = 'Asha'"));
assert($helps("city = 'Pune' AND name = 'Asha'") && $helps("city = 'Pune' ORDER BY name"));

echo "All checks passed.\n";
