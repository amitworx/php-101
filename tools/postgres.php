<?php

declare(strict_types=1);

/**
 * Connects to the PostgreSQL server from compose.yaml. The first call creates a schema just for
 * this script and removes it at the end, so that the examples don't disturb each other.
 */
function postgres(): PDO
{
    static $schema = null;

    $connect = fn (): PDO => new PDO('pgsql:host=127.0.0.1;port=5491;dbname=shop', 'book', 'book', [
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $pdo = $connect();
    if ($schema === null && getenv('PHP101_SCHEMA')) {
        $schema = getenv('PHP101_SCHEMA'); // started by another example
    }
    if ($schema === null) {
        $schema = 'demo_' . bin2hex(random_bytes(6));
        $pdo->exec("CREATE SCHEMA $schema");
        putenv("PHP101_SCHEMA=$schema");
        register_shutdown_function(function () use ($connect, $schema): void {
            $connect()->exec("SET client_min_messages = warning; DROP SCHEMA $schema CASCADE");
        });
    }
    $pdo->exec("SET search_path = $schema");

    return $pdo;
}
