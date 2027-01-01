<?php

declare(strict_types=1);

return [
    'up' => 'CREATE TABLE orders (
        id          INTEGER PRIMARY KEY,
        customer_id INTEGER NOT NULL REFERENCES customers (id) ON DELETE RESTRICT,
        total       INTEGER NOT NULL,
        placed_at   TEXT NOT NULL
    ) STRICT;
    CREATE INDEX orders_by_customer ON orders (customer_id, placed_at)',
    'down' => 'DROP TABLE orders',
];
