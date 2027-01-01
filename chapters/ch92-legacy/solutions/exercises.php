<?php

declare(strict_types=1);

// 1. Make a full copy of the files and the database, and try the copy out on another computer. Put the code in Git.
//    Change the passwords that are in it. Log errors. Look for the worst holes. Write down the ten most important paths.

// 2. In 7.4, 'abc' == 0 was true, so it was found. In PHP 8, it's false. Nobody tells you. With true as the third
//    parameter, it's strict, and the same in both.
assert(in_array('abc', [0, 1, 2]) === false);

// 3. != null is a loose comparison, so it also throws away 0, '', false and []. A strict !== null would be a change!
function f($a)
{
    $r = array();
    foreach ($a as $k => $v) {
        if ($v != null) {
            $r[] = $v;
        }
    }

    return $r;
}
$modern = fn (array $values): array => array_values(array_filter($values, fn (mixed $value): bool => $value != null));
foreach ([[], [1, 0, null, 'a', '', false, [], '0', 0.0], ['x' => 1, 'y' => null]] as $case) {
    assert($modern($case) === f($case));
}
// array_filter without a function would be shorter, but it also throws away the text '0', which the old code keeps.
assert(array_values(array_filter(['0'])) === [] && f(['0']) === ['0']);

// 4. 7.4 is followed by 8.0.
/** @return list<string> */
function upgradePath(string $from, string $to): array
{
    $versions = ['7.0', '7.1', '7.2', '7.3', '7.4', '8.0', '8.1', '8.2', '8.3', '8.4', '8.5', '8.6'];
    $start = array_search($from, $versions, true);
    $end = array_search($to, $versions, true);
    if ($start === false || $end === false) {
        throw new DomainException('I don\'t know this version.');
    }

    return array_slice($versions, $start + 1, max(0, $end - $start));
}
assert(upgradePath('7.4', '8.2') === ['8.0', '8.1', '8.2'] && upgradePath('8.6', '8.4') === []);

echo "All checks passed.\n";
