<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE people (id INTEGER PRIMARY KEY, name TEXT NOT NULL);
    INSERT INTO people (name) VALUES ('Asha Nair'), ('Ben Cole'), ('Cher')");

// 1. Expand: new columns that may be empty. The old program doesn't notice.
$pdo->exec('ALTER TABLE people ADD COLUMN first_name TEXT');
$pdo->exec('ALTER TABLE people ADD COLUMN last_name TEXT');

// 2. Release a program that writes both the old and the new columns.

// 3. Fill in the old rows, in small portions.
$next = $pdo->prepare('SELECT id, name FROM people WHERE first_name IS NULL ORDER BY id LIMIT 2');
$fill = $pdo->prepare('UPDATE people SET first_name = ?, last_name = ? WHERE id = ?');
do {
    $next->execute();
    $rows = $next->fetchAll(PDO::FETCH_ASSOC);
    foreach ($rows as $row) {
        [$first, $last] = explode(' ', $row['name'], 2) + [1 => ''];
        $fill->execute([$first, $last, $row['id']]);
    }
    echo count($rows), " rows filled\n";
} while ($rows !== []);

// 4. Release a program that reads only the new columns.
// 5. Contract: remove the old one.
$pdo->exec('ALTER TABLE people DROP COLUMN name');

echo json_encode($pdo->query('SELECT first_name, last_name FROM people')->fetchAll(PDO::FETCH_NUM)), "\n";
