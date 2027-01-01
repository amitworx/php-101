<?php

declare(strict_types=1);

require_once __DIR__ . '/Contact.php';
require_once __DIR__ . '/Contacts.php';

function contactsDatabase(): PDO
{
    $pdo = new PDO('sqlite::memory:', options: [PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC]);
    $pdo->exec("CREATE TABLE contacts (
        id         INTEGER PRIMARY KEY,
        name       TEXT NOT NULL,
        email      TEXT NOT NULL UNIQUE,
        city       TEXT NOT NULL DEFAULT '',
        version    INTEGER NOT NULL DEFAULT 1,
        deleted_at TEXT
    ) STRICT");

    return $pdo;
}
