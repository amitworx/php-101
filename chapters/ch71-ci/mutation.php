<?php

declare(strict_types=1);

$source = 'return $total >= 5000 ? 0 : 400;';
$mutants = [
    'the original' => $source,
    '>= becomes >' => str_replace('>=', '>', $source),
    '>= becomes <' => str_replace('>=', '<', $source),
    '400 becomes 401' => str_replace('400', '401', $source),
];
$tests = [[1000, 400], [9000, 0]]; // somebody forgot the edge

foreach ($mutants as $name => $code) {
    $shipping = eval("return static function (int \$total): int { $code };");
    $green = array_all($tests, fn (array $t): bool => $shipping($t[0]) === $t[1]);
    echo str_pad($name, 18), $green ? 'tests are green' : 'found', "\n";
}
