<?php

declare(strict_types=1);

// 1. a) An API key, one for each station  b) A session  c) The authorization code flow with PKCE
//    (Client credentials would fit a nightly job on a server.)

// 2. The word "Bearer" may be written in any case.
function bearerToken(string $header): ?string
{
    return preg_match('/^Bearer +([A-Za-z0-9\-._~+\/]+=*)$/Di', trim($header), $m) === 1 ? $m[1] : null;
}
assert(bearerToken('Bearer abc.def-1') === 'abc.def-1' && bearerToken('bearer x') === 'x');
assert(bearerToken('Basic abc') === null && bearerToken('Bearer') === null && bearerToken('Bearer a b') === null);

// 3. Compare whole words, never with str_contains.
function hasScope(string $granted, string $needed): bool
{
    $area = explode(':', $needed)[0];
    $list = explode(' ', $granted);

    return in_array($needed, $list, true) || in_array("$area:*", $list, true);
}
assert(hasScope('orders:read books:*', 'books:write') && hasScope('orders:read', 'orders:read'));
assert(!hasScope('orders:read', 'orders:write') && !hasScope('reorders:*', 'orders:read'));

// 4. Keep enough to recognise it, and not enough to use it.
function redact(string $log): string
{
    return (string) preg_replace('/(Bearer +[^\s]{4})[^\s]+/i', '$1...', $log);
}
assert(redact('GET /books Authorization: Bearer abcdefgh1234 200') === 'GET /books Authorization: Bearer abcd... 200');

echo "All checks passed.\n";
