<?php

declare(strict_types=1);

/** 1,000 customers with 50,000 orders, always the same ones. */
function bigShop(PDO $pdo): void
{
    $pdo->exec("
        SET max_parallel_workers_per_gather = 0;
        CREATE TABLE orders (
            id          integer PRIMARY KEY,
            customer_id integer NOT NULL,
            status      text NOT NULL,
            total       integer NOT NULL,
            placed_at   timestamp NOT NULL
        );
        INSERT INTO orders
        SELECT n, 1 + n * 7919 % 1000, CASE WHEN n % 100 = 0 THEN 'open' ELSE 'done' END, 100 + n % 900,
               timestamp '2026-01-01' + n * interval '10 minutes'
        FROM generate_series(1, 50000) n;
        ANALYZE orders;
    ");
}
