<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Sql.php';

$db = new Sql();

$db->run("CREATE TABLE customers (
    id    INTEGER PRIMARY KEY,
    email TEXT NOT NULL UNIQUE,
    city  TEXT NOT NULL DEFAULT 'unknown',
    age   INTEGER CHECK (age >= 18)
) STRICT");

$db->attempt("INSERT INTO customers (email, age) VALUES ('asha@example.com', 31)");
$db->attempt("INSERT INTO customers (email, age) VALUES ('asha@example.com', 40)");
$db->attempt("INSERT INTO customers (email, age) VALUES ('ben@example.com', 12)");
$db->attempt("INSERT INTO customers (email) VALUES (NULL)");
echo "\n";
$db->show('SELECT * FROM customers');
