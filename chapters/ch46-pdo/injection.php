<?php

declare(strict_types=1);

$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE users (name TEXT, role TEXT);
    INSERT INTO users VALUES ('asha', 'admin'), ('ben', 'customer'), ('cleo', 'customer')");

function findUnsafe(PDO $pdo, string $name): array
{
    return $pdo->query("SELECT name, role FROM users WHERE name = '$name'")->fetchAll(PDO::FETCH_KEY_PAIR);
}

function findSafe(PDO $pdo, string $name): array
{
    $query = $pdo->prepare('SELECT name, role FROM users WHERE name = ?');
    $query->execute([$name]);

    return $query->fetchAll(PDO::FETCH_KEY_PAIR);
}

$attack = "x' OR '1'='1";
echo json_encode(findUnsafe($pdo, 'ben')), "\n";
echo json_encode(findUnsafe($pdo, $attack)), "\n";
echo json_encode(findSafe($pdo, 'ben')), "\n";
echo json_encode(findSafe($pdo, $attack)), "\n";
