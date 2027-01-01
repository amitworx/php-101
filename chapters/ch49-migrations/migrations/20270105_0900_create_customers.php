<?php

declare(strict_types=1);

return [
    'up' => 'CREATE TABLE customers (
        id    INTEGER PRIMARY KEY,
        name  TEXT NOT NULL,
        email TEXT NOT NULL UNIQUE
    ) STRICT',
    'down' => 'DROP TABLE customers',
];
