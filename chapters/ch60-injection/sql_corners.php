<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE users (id INTEGER PRIMARY KEY, name TEXT, secret TEXT);
    INSERT INTO users (name, secret) VALUES ('Asha', 'likes tea'), ('Ben', 'afraid of geese')");

// 1. ORDER BY from the address. The input is a whole SQL expression!
$sort = "(SELECT CASE WHEN secret LIKE 'a%' THEN 0 ELSE 1 END)";
echo 'Unsafe sort: ', implode(', ', $pdo->query("SELECT name FROM users ORDER BY $sort")->fetchAll(PDO::FETCH_COLUMN)), "\n";

$allowed = ['name' => 'name', 'newest' => 'id DESC'];
$order = $allowed[$sort] ?? 'name';
echo 'Safe sort:   ', implode(', ', $pdo->query("SELECT name FROM users ORDER BY $order")->fetchAll(PDO::FETCH_COLUMN)), "\n";

// 2. A value from our own database, glued into the next query
$pdo->prepare('INSERT INTO users (name) VALUES (?)')->execute(["x' UNION SELECT secret FROM users WHERE id = 2 --"]);
$name = $pdo->query('SELECT name FROM users WHERE id = 3')->fetchColumn();
echo 'Second order: ', $pdo->query("SELECT name FROM users WHERE name = '$name'")->fetchColumn(), "\n";
