<?php

declare(strict_types=1);

// 1. 31. A JOIN with the customers makes it 1, or an IN with all the customer IDs makes it 2.
// 2. The index is sorted by price, and not by price * 1.18. Write: WHERE price > 1000 / 1.18

// 3. One query, and then we restore the order.
/**
 * @param list<int> $ids
 * @return array<int, string>
 */
function loadByIds(PDO $pdo, array $ids): array
{
    if ($ids === []) {
        return [];
    }
    $marks = implode(', ', array_fill(0, count($ids), '?'));
    $query = $pdo->prepare("SELECT id, name FROM products WHERE id IN ($marks)");
    $query->execute($ids);
    $found = $query->fetchAll(PDO::FETCH_KEY_PAIR);

    return array_filter(array_replace(array_fill_keys($ids, null), $found), is_string(...));
}
$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE products (id INTEGER PRIMARY KEY, name TEXT);
    INSERT INTO products (name) VALUES ('Lamp'), ('Desk'), ('Mug')");
assert(loadByIds($pdo, [3, 99, 1]) === [3 => 'Mug', 1 => 'Lamp'] && loadByIds($pdo, []) === []);

// 4. A cursor comes from outside, so anything can be in it.
/** @param list<scalar> $values */
function encodeCursor(array $values): string
{
    return rtrim(strtr(base64_encode(json_encode($values, JSON_THROW_ON_ERROR)), '+/', '-_'), '=');
}
/** @return list<scalar>|null */
function decodeCursor(string $cursor): ?array
{
    $json = base64_decode(strtr($cursor, '-_', '+/'), true);
    $values = $json === false ? null : json_decode($json, true);

    return is_array($values) && array_is_list($values) && array_all($values, fn (mixed $v): bool => is_scalar($v)) ? $values : null;
}
assert(decodeCursor(encodeCursor(['2027-01-15', 7])) === ['2027-01-15', 7]);
assert(decodeCursor('garbage!') === null && decodeCursor('') === null && decodeCursor(encodeCursor([[1]])) === null);

echo "All checks passed.\n";
