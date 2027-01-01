<?php

declare(strict_types=1);

// 2. a) 422 (or 400)  b) 401  c) 503 (or 500)  d) 201, or a 303 that leads to the page with the comment

// 3. Only the first digit counts.
function statusGroup(int $code): string
{
    return match (intdiv($code, 100)) {
        2 => 'ok',
        3 => 'redirect',
        4 => 'your fault',
        5 => 'my fault',
        default => 'unknown',
    };
}
assert(statusGroup(204) === 'ok' && statusGroup(303) === 'redirect');
assert(statusGroup(404) === 'your fault' && statusGroup(503) === 'my fault' && statusGroup(999) === 'unknown');

// 4. Take the fragment off, add the query, and put the fragment back at the end.
/** @param array<string, scalar> $more */
function addQuery(string $url, array $more): string
{
    [$url, $fragment] = explode('#', $url, 2) + [1 => null];
    $url .= (str_contains($url, '?') ? '&' : '?') . http_build_query($more);

    return $fragment === null ? $url : "$url#$fragment";
}
assert(addQuery('/shop', ['page' => 2]) === '/shop?page=2');
assert(addQuery('/shop?q=tea#top', ['page' => 2, 'sort' => 'a b']) === '/shop?q=tea&page=2&sort=a+b#top');

echo "All checks passed.\n";
