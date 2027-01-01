<?php

declare(strict_types=1);

/** The small shop that we use in this chapter. */
function createShop(Sql $db): void
{
    $db->run("
        CREATE TABLE customers (
            id   INTEGER PRIMARY KEY,
            name TEXT NOT NULL,
            city TEXT NOT NULL
        ) STRICT;
        CREATE TABLE products (
            id    INTEGER PRIMARY KEY,
            name  TEXT NOT NULL,
            price INTEGER NOT NULL CHECK (price >= 0)
        ) STRICT;
        CREATE TABLE orders (
            id          INTEGER PRIMARY KEY,
            customer_id INTEGER NOT NULL REFERENCES customers (id),
            placed_on   TEXT NOT NULL
        ) STRICT;
        CREATE TABLE order_lines (
            order_id   INTEGER NOT NULL REFERENCES orders (id) ON DELETE CASCADE,
            product_id INTEGER NOT NULL REFERENCES products (id),
            quantity   INTEGER NOT NULL CHECK (quantity > 0),
            price      INTEGER NOT NULL,
            PRIMARY KEY (order_id, product_id)
        ) STRICT;

        INSERT INTO customers (name, city) VALUES ('Asha', 'Pune'), ('Ben', 'Leeds'), ('Cleo', 'Pune');
        INSERT INTO products (name, price) VALUES ('Lamp', 799), ('Desk', 4500), ('Mug', 250);
        INSERT INTO orders (customer_id, placed_on) VALUES (1, '2027-01-05'), (1, '2027-01-12'), (2, '2027-01-13');
        INSERT INTO order_lines VALUES (1, 1, 2, 799), (1, 3, 4, 250), (2, 2, 1, 4500), (3, 3, 1, 250);
    ");
}
