<?php

declare(strict_types=1);

/** Starts the book API with a fresh database, which is removed at the end. */
function startApi(): Site
{
    $file = __DIR__ . '/out_' . getmypid() . '.db';
    putenv("BOOKS_DB=$file");
    $pdo = new PDO("sqlite:$file");
    $pdo->exec("CREATE TABLE books (id INTEGER PRIMARY KEY AUTOINCREMENT, title TEXT NOT NULL, price INTEGER NOT NULL);
        CREATE TABLE idempotency (key TEXT PRIMARY KEY, hash TEXT NOT NULL, answer TEXT NOT NULL);
        INSERT INTO books (title, price) VALUES ('Tea for Two', 300), ('The Night Train', 420),
            ('Kites over Pune', 250), ('A Box of Rain', 380), ('Seven Lamps', 199)");
    $site = new Site(__DIR__ . '/site', __DIR__ . '/site/api.php');
    register_shutdown_function(function () use ($file, &$site): void {
        $site = null; // stops the server, so that the file is free
        @unlink($file);
    });

    return $site;
}
