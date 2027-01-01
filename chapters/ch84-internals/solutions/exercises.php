<?php

declare(strict_types=1);

// 1. Both variables point to the same array.
$list = range(1, 100_000);
function lookAt(array $numbers): int
{
    return memory_get_usage();
}
$before = memory_get_usage();
assert(lookAt($list) - $before < 1000);

// 2. T_FUNCTION also appears with closures. A name follows only for real functions and methods.
function countFunctions(string $code): int
{
    $tokens = array_values(array_filter(PhpToken::tokenize($code), fn (PhpToken $t): bool => !$t->isIgnorable()));
    $count = 0;
    foreach ($tokens as $i => $token) {
        $count += $token->is(T_FUNCTION) && ($tokens[$i + 1] ?? null)?->is(T_STRING) ? 1 : 0;
    }

    return $count;
}
assert(countFunctions('<?php function a() {} $f = function () {}; class B { function c() {} }') === 2);

// 3. Only b). In a) and c), the counter drops to zero, and the memory is free at once.

// 4. The field names are those of opcache_get_status().
/**
 * @param array{memory_usage: array<string, int|float>, opcache_statistics: array<string, int|float>} $status
 * @return list<string>
 */
function opcacheAdvice(array $status): array
{
    $memory = $status['memory_usage'];
    $statistics = $status['opcache_statistics'];
    $all = $memory['used_memory'] + $memory['free_memory'] + $memory['wasted_memory'];

    return array_values(array_filter([
        $statistics['opcache_hit_rate'] < 99 ? 'The hit rate is low.' : null,
        $memory['free_memory'] < $all * 0.1 ? 'Increase memory_consumption.' : null,
        $statistics['num_cached_keys'] >= $statistics['max_cached_keys'] ? 'Increase max_accelerated_files.' : null,
    ]));
}
$good = ['memory_usage' => ['used_memory' => 50, 'free_memory' => 50, 'wasted_memory' => 0],
    'opcache_statistics' => ['opcache_hit_rate' => 99.9, 'num_cached_keys' => 10, 'max_cached_keys' => 100]];
assert(opcacheAdvice($good) === []);
$good['memory_usage']['free_memory'] = 1;
assert(opcacheAdvice($good) === ['Increase memory_consumption.']);

echo "All checks passed.\n";
