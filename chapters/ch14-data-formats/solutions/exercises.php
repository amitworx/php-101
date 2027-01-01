<?php

declare(strict_types=1);

// 1. There and back again.
$data = ['a' => 1, 'b' => [true, null]];
$json = json_encode($data, JSON_THROW_ON_ERROR);
assert(json_decode($json, true, flags: JSON_THROW_ON_ERROR) === $data);

// 2. Sort by score, high to low, and take the first.
$people = json_decode('[{"n":"Ana","s":70},{"n":"Bo","s":90}]', true, flags: JSON_THROW_ON_ERROR);
usort($people, fn ($x, $y) => $y['s'] <=> $x['s']);
assert($people[0]['n'] === 'Bo');

// 3. Write to memory, go back to the start, and read it all.
function toCsv(array $rows): string
{
    $stream = fopen('php://memory', 'r+b');
    foreach ($rows as $row) {
        fputcsv($stream, $row, escape: '');
    }
    rewind($stream);

    return stream_get_contents($stream);
}
assert(toCsv([['a', 'b c'], ['1', 'x,y']]) === "a,\"b c\"\n1,\"x,y\"\n");

// 4. Attributes are read with square brackets.
$sum = 0;
foreach (simplexml_load_string('<cart><item price="40"/><item price="25"/></cart>')->item as $item) {
    $sum += (int) $item['price'];
}
assert($sum === 65);

// 5. Catch the exception and answer calmly.
function tryJson(string $text): mixed
{
    try {
        return json_decode($text, true, flags: JSON_THROW_ON_ERROR);
    } catch (JsonException) {
        return 'bad json';
    }
}
assert(tryJson('[1]') === [1] && tryJson('{oops}') === 'bad json');

echo "All checks passed.\n";
