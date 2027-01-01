<?php

declare(strict_types=1);

/** @param array<string, scalar> $values */
function insert(PDO $pdo, string $table, array $values): int
{
    $columns = implode(', ', array_keys($values));
    $marks = implode(', ', array_fill(0, count($values), '?'));
    $pdo->prepare("INSERT INTO $table ($columns) VALUES ($marks)")->execute(array_values($values));

    return (int) $pdo->lastInsertId();
}

function aUser(PDO $pdo, string ...$with): int
{
    static $number = 0;
    $number++;

    return insert($pdo, 'users', $with + ['email' => "user$number@example.com", 'is_admin' => '0']);
}

function anOrder(PDO $pdo, int|string ...$with): int
{
    return insert($pdo, 'orders', $with + ['total' => 1000, 'status' => 'open'] + (isset($with['user_id']) ? [] : ['user_id' => aUser($pdo)]));
}
