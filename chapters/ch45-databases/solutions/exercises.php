<?php

declare(strict_types=1);

require __DIR__ . '/../../../tools/Sql.php';
require __DIR__ . '/../shop.php';

$db = new Sql();
createShop($db);

// 1. books(id, title, author), members(id, name), loans(id, book_id, member_id, lent_on, returned_on).
//    A loan belongs to one book and one member. Both are one-to-many.
$db->run('
    CREATE TABLE books (id INTEGER PRIMARY KEY, title TEXT NOT NULL) STRICT;
    CREATE TABLE members (id INTEGER PRIMARY KEY, name TEXT NOT NULL) STRICT;
    CREATE TABLE loans (
        id          INTEGER PRIMARY KEY,
        book_id     INTEGER NOT NULL REFERENCES books (id),
        member_id   INTEGER NOT NULL REFERENCES members (id),
        lent_on     TEXT NOT NULL,
        returned_on TEXT
    ) STRICT;
');

// 2. Keep all products on the left, and look for those without a partner.
$db->run("INSERT INTO products (name, price) VALUES ('Chair', 1900)");
$never = $db->pdo->query('
    SELECT p.name FROM products p
    LEFT JOIN order_lines l ON l.product_id = p.id
    WHERE l.product_id IS NULL
')->fetchAll(PDO::FETCH_COLUMN);
assert($never === ['Chair']);

// 3. One pile for each day.
$perDay = $db->pdo->query('
    SELECT o.placed_on, SUM(l.quantity * l.price) AS turnover
    FROM orders o JOIN order_lines l ON l.order_id = o.id
    GROUP BY o.placed_on ORDER BY o.placed_on
')->fetchAll(PDO::FETCH_KEY_PAIR);
assert($perDay === ['2027-01-05' => 2598, '2027-01-12' => 4500, '2027-01-13' => 250]);

// 4. A fourth course doesn't fit, and "who takes maths?" needs three comparisons.
//    Use a table enrolments(student_id, course_id).

echo "All checks passed.\n";
