<?php

declare(strict_types=1);

// 1. The names PHP gives to each type.
$types = array_map(get_debug_type(...), [7, '7', 7.0, [7], null]);
assert($types === ['int', 'string', 'float', 'array', 'null']);

// 2. '0', 0.0 and [] are false. 'false' is a text with five letters, and
//    ' ' contains a space, so both are true.
assert((bool) '0' === false && (bool) 0.0 === false && (bool) [] === false);
assert((bool) 'false' === true && (bool) ' ' === true);

// 3. 1210 paise each.
assert(3 * 1210 === 3630);

// 4. filter_var does the checking. It returns false for bad input.
function age(string $text): ?int
{
    $age = filter_var($text, FILTER_VALIDATE_INT, [
        'options' => ['min_range' => 0, 'max_range' => 130],
    ]);

    return $age === false ? null : $age;
}
assert(age('34') === 34);
assert(age('0') === 0);
assert(age('200') === null);
assert(age('old') === null);

echo "All checks passed.\n";
