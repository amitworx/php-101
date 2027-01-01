<?php

declare(strict_types=1);

// 1. For example: $products, $isPaid, sendInvoice(), $secondLine, CustomerImport. It depends on the contents.

// 2. Each special case leaves at once. The normal case is the last line.
/** @param array{active: bool, age: int}|null $user */
function greeting(?array $user): string
{
    if ($user === null) {
        return 'unknown';
    }
    if (!$user['active']) {
        return 'blocked';
    }
    if ($user['age'] < 18) {
        return 'too young';
    }

    return 'welcome';
}
assert(greeting(null) === 'unknown');
assert(greeting(['active' => false, 'age' => 30]) === 'blocked');
assert(greeting(['active' => true, 'age' => 15]) === 'too young');
assert(greeting(['active' => true, 'age' => 30]) === 'welcome');

// 3. The same table of cases runs against the old and the new version.
ob_start();
require __DIR__ . '/../before.php';
require __DIR__ . '/../after.php';
ob_end_clean();
$cases = [
    // grams, abroad, express, expected
    [100, false, false, 40],
    [500, false, false, 40],
    [501, false, false, 60],
    [1501, true, false, 650],
    [501, true, true, 410],
];
foreach ($cases as [$grams, $abroad, $express, $expected]) {
    $old = calc([['w' => $grams, 'q' => 1]], $abroad ? 2 : 1, $express);
    $new = new Postage()->price([new ParcelItem($grams, 1)], $abroad ? Zone::Abroad : Zone::Domestic, $express);
    assert((int) $old === $expected && $new === $expected);
}

// 4. Each name says what it does, and exportAs($rows, true) is no longer a riddle.
function exportJson(array $rows): string
{
    return json_encode($rows, JSON_THROW_ON_ERROR);
}
function exportText(array $rows): string
{
    return implode("\n", array_map(fn (array $row): string => implode(', ', $row), $rows));
}
assert(exportJson([['a', 1]]) === '[["a",1]]' && exportText([['a', 1], ['b', 2]]) === "a, 1\nb, 2");

echo "All checks passed.\n";
