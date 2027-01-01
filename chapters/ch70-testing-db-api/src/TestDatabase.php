<?php

declare(strict_types=1);

final class TestDatabase
{
    private static ?PDO $pdo = null;

    public static function connect(): PDO
    {
        return self::$pdo ??= self::create(getenv('TEST_DSN') ?: 'sqlite::memory:');
    }

    private static function create(string $dsn): PDO
    {
        if ($dsn !== 'sqlite::memory:' && !str_contains($dsn, '_test')) {
            throw new LogicException('This does not look like a test database!');
        }
        $pdo = new PDO($dsn, options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
        // In a real project, the migrations from Chapter 49 run here.
        $pdo->exec('CREATE TABLE users (id INTEGER PRIMARY KEY, email TEXT NOT NULL UNIQUE, is_admin INTEGER NOT NULL DEFAULT 0);
            CREATE TABLE orders (id INTEGER PRIMARY KEY, user_id INTEGER NOT NULL, total INTEGER NOT NULL, status TEXT NOT NULL)');

        return $pdo;
    }
}
