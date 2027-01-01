<?php

declare(strict_types=1);

final class EmailTaken extends DomainException {}

function register(PDO $pdo, string $email): void
{
    try {
        $pdo->prepare('INSERT INTO users (email) VALUES (?)')->execute([$email]);
    } catch (PDOException $problem) {
        if (str_starts_with((string) $problem->getCode(), '23')) {
            throw new EmailTaken("$email is already registered.", previous: $problem);
        }
        throw $problem;
    }
}

$pdo = new PDO('sqlite::memory:');
$pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY, email TEXT NOT NULL UNIQUE)');

register($pdo, 'asha@example.com');
try {
    register($pdo, 'asha@example.com');
} catch (EmailTaken $problem) {
    echo $problem->getMessage(), "\n";
    echo $problem->getPrevious()->getMessage(), "\n";
}
