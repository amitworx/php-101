<?php

declare(strict_types=1);

// 1. The job isn't needed. A photo only with consent, and never as a duty. For age groups, the year of
//    birth may be enough. Phone or email, and not both. Bank details only if the fee is really collected.

// 2. Table names can't be placeholders, so they come from our own list.
/** @param array<string, string> $tables table => column with the person's number */
function exportPerson(PDO $pdo, int $id, array $tables): string
{
    $export = [];
    foreach ($tables as $table => $column) {
        $query = $pdo->prepare("SELECT * FROM $table WHERE $column = ?");
        $query->execute([$id]);
        $export[$table] = $query->fetchAll(PDO::FETCH_ASSOC);
    }

    return json_encode($export, JSON_THROW_ON_ERROR | JSON_UNESCAPED_UNICODE);
}
$pdo = new PDO('sqlite::memory:');
$pdo->exec("CREATE TABLE users (id INTEGER, name TEXT); CREATE TABLE orders (user_id INTEGER, total INTEGER);
    INSERT INTO users VALUES (1, 'Asha'), (2, 'Ben'); INSERT INTO orders VALUES (1, 799), (2, 5)");
assert(exportPerson($pdo, 1, ['users' => 'id', 'orders' => 'user_id'])
    === '{"users":[{"id":1,"name":"Asha"}],"orders":[{"user_id":1,"total":799}]}');

// 3. One letter is enough to recognise your own address.
function maskEmail(string $email): string
{
    [$name, $host] = explode('@', $email, 2) + ['', ''];

    return mb_substr($name, 0, 1) . '***@' . $host;
}
assert(maskEmail('asha.nair@example.com') === 'a***@example.com');

// 4. At least: the person who can switch things off, the person who talks to the customers,
//    someone for the law, and your hosting company. And a replacement for each of them.

echo "All checks passed.\n";
