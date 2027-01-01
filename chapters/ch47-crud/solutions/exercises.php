<?php

declare(strict_types=1);

require __DIR__ . '/../src/database.php';

// 1. As a function here. In the repository, it would be a method.
function restore(PDO $pdo, int $id): bool
{
    $query = $pdo->prepare('UPDATE contacts SET deleted_at = NULL WHERE id = ? AND deleted_at IS NOT NULL');
    $query->execute([$id]);

    return $query->rowCount() === 1;
}
$pdo = contactsDatabase();
$contacts = new Contacts($pdo);
$id = $contacts->create(new Contact(null, 'Asha', 'asha@example.com'))->id;
$contacts->delete($id);
assert($contacts->find($id) === null && restore($pdo, $id) && $contacts->find($id)->name === 'Asha');
assert(!restore($pdo, $id));

// 2. A column created_at in the table, and in the search:
//    if ($after !== null) { $where[] = 'created_at > :after'; $values['after'] = $after->format('Y-m-d H:i:s'); }

// 3. Only names from our own list get into the SQL.
/** @param list<string> $allowed */
function parseSort(string $input, array $allowed): string
{
    $parts = [];
    foreach (explode(',', $input) as $piece) {
        $column = ltrim($piece, '-');
        if (in_array($column, $allowed, true)) {
            $parts[$column] = $column . (str_starts_with($piece, '-') ? ' DESC' : ' ASC');
        }
    }

    return $parts === [] ? "$allowed[0] ASC" : implode(', ', $parts);
}
assert(parseSort('-price,name', ['name', 'price']) === 'price DESC, name ASC');
assert(parseSort('1; DROP TABLE x', ['name', 'price']) === 'name ASC');

// 4. Collect, hand over, start again.
/** @return Generator<int, list<mixed>> */
function chunked(iterable $rows, int $size): Generator
{
    $batch = [];
    foreach ($rows as $row) {
        $batch[] = $row;
        if (count($batch) === $size) {
            yield $batch;
            $batch = [];
        }
    }
    if ($batch !== []) {
        yield $batch;
    }
}
assert(iterator_to_array(chunked(range(1, 5), 2)) === [[1, 2], [3, 4], [5]]);
assert(iterator_to_array(chunked([], 2)) === []);

echo "All checks passed.\n";
