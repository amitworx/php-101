<?php

declare(strict_types=1);

// 1. My order: 1 gives I, 2 gives II, then 5, 4, 6, 10, 9, and then 39 as a big final check.
//    After "4", the table was born. Until then, str_repeat was enough.
function romanNumber(int $n): string
{
    $result = '';
    foreach (['X' => 10, 'IX' => 9, 'V' => 5, 'IV' => 4, 'I' => 1] as $letters => $value) {
        $result .= str_repeat($letters, intdiv($n, $value));
        $n %= $value;
    }

    return $result;
}
foreach ([1 => 'I', 2 => 'II', 5 => 'V', 4 => 'IV', 6 => 'VI', 10 => 'X', 9 => 'IX', 39 => 'XXXIX'] as $n => $expected) {
    assert(romanNumber($n) === $expected);
}

// 2. The first assert was red, and the other two protect what already worked.
function slug(string $title): string
{
    return trim((string) preg_replace('/[^a-z0-9]+/', '-', strtolower($title)), '-');
}
assert(slug('Hello  World!') === 'hello-world');
assert(slug('Lamp') === 'lamp' && slug('!!!') === '');

// 3. pieces => paid pieces: 1 => 1, 2 => 2, 3 => 2, 5 => 4, 6 => 4
//    To ask: with 6 pieces, are two free? Does it work with different colours? Together with a voucher?
//    (If all pieces are the same product, "the cheapest" is simply one of them.)
function paidPieces(int $pieces): int
{
    return $pieces - intdiv($pieces, 3);
}
assert(array_map(paidPieces(...), [1, 2, 3, 5, 6]) === [1, 2, 2, 4, 4]);

echo "All checks passed.\n";
