<?php

declare(strict_types=1);

// 1. Filter and then sort. rsort also gives clean keys.
$big = array_filter([12, 5, 8, 130, 44], fn (int $n): bool => $n > 10);
rsort($big);
assert($big === [130, 44, 12]);

// 2. Split into words and count.
$counts = array_count_values(explode(' ', 'to be or not to be'));
assert($counts === ['to' => 2, 'be' => 2, 'or' => 1, 'not' => 1]);

// 3. The department becomes the key, and [] adds a name to its list.
$people = [
    ['name' => 'Ana', 'dept' => 'IT'],
    ['name' => 'Bo', 'dept' => 'HR'],
    ['name' => 'Cy', 'dept' => 'IT'],
];
$groups = [];
foreach ($people as ['name' => $name, 'dept' => $dept]) {
    $groups[$dept][] = $name;
}
assert($groups === ['IT' => ['Ana', 'Cy'], 'HR' => ['Bo']]);

// 4. Map over the keys and the values together.
$pairs = ['a' => 1, 'b' => 2];
$text = implode(', ', array_map(fn ($k, $v) => "$k=$v", array_keys($pairs), $pairs));
assert($text === 'a=1, b=2');

// 5. Both sides can name positions.
$list = [1, 2, 3];
[$list[0], $list[2]] = [$list[2], $list[0]];
assert($list === [3, 2, 1]);

echo "All checks passed.\n";
