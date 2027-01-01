<?php

declare(strict_types=1);

// 1. POST /loans with {"book_id": 3, "member_id": 7}   -> 201
//    POST /loans/12/return  or  PATCH /loans/12 with {"returned_on": "2027-01-15"}
//    GET /members/7/loans
// 2. a) 201  b) 400  c) 422  d) 401  e) 409 (or 412, if the client sent an If-Match header)

// 3. http_build_query takes care of the special characters.
/** @param array<string, scalar> $query */
function nextLink(string $path, array $query, ?int $after): ?string
{
    return $after === null ? null : $path . '?' . http_build_query(['after' => $after] + $query);
}
assert(nextLink('/v1/books', ['q' => 'tea & milk', 'after' => 4], 9) === '/v1/books?after=9&q=tea+%26+milk');
assert(nextLink('/v1/books', [], null) === null);

// 4. Look at each wish, without its q value.
function negotiate(string $accept): bool
{
    if (trim($accept) === '') {
        return true;
    }
    foreach (explode(',', $accept) as $wish) {
        $type = strtolower(trim(explode(';', $wish)[0]));
        if (in_array($type, ['application/json', 'application/*', '*/*'], true)) {
            return true;
        }
    }

    return false;
}
assert(negotiate('application/json') && negotiate('text/html, */*;q=0.1') && negotiate(''));
assert(!negotiate('text/html, application/xml'));

echo "All checks passed.\n";
