<?php

declare(strict_types=1);

// 2. After the first line it's int|string, after the second it's string.

// 3. The check narrows mixed down to string.
function firstWord(mixed $value): string
{
    if (!is_string($value)) {
        return '';
    }

    return explode(' ', trim($value))[0];
}
assert(firstWord(' hello big world') === 'hello');
assert(firstWord(42) === '' && firstWord(null) === '');

// 4. Both the input and the result are described exactly.
/**
 * @param list<array{name: string, city: string}> $people
 * @return array<string, list<string>>
 */
function groupByCity(array $people): array
{
    $groups = [];
    foreach ($people as $person) {
        $groups[$person['city']][] = $person['name'];
    }

    return $groups;
}
assert(groupByCity([
    ['name' => 'Asha', 'city' => 'Pune'],
    ['name' => 'Ben', 'city' => 'Leeds'],
    ['name' => 'Cleo', 'city' => 'Pune'],
]) === ['Pune' => ['Asha', 'Cleo'], 'Leeds' => ['Ben']]);

echo "All checks passed.\n";
