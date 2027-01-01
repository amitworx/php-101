<?php

declare(strict_types=1);

// 1. The class OrderLine and the method getTotal.
// 2. Often: missing blank lines, spaces around operators, and braces.

// 3. Turn the separators into spaces, and let ucwords do the rest.
function toStudlyCaps(string $name): string
{
    return str_replace(' ', '', ucwords(str_replace(['_', '-'], ' ', $name)));
}
function toCamelCase(string $name): string
{
    return lcfirst(toStudlyCaps($name));
}
assert(toStudlyCaps('order_line') === 'OrderLine');
assert(toCamelCase('total-price') === 'totalPrice');

// 4. Line numbers start at 1, and array keys at 0.
/** @return list<int> */
function longLines(string $text, int $limit = 80): array
{
    $numbers = [];
    foreach (explode("\n", $text) as $index => $line) {
        if (mb_strlen($line) > $limit) {
            $numbers[] = $index + 1;
        }
    }

    return $numbers;
}
assert(longLines("short\n" . str_repeat('x', 81) . "\n" . str_repeat('x', 80)) === [2]);

echo "All checks passed.\n";
