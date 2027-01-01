<?php

declare(strict_types=1);

// 1. One digit from 1 to 9, and then five more.
$isPin = fn (string $s): bool => preg_match('/\A[1-9]\d{5}\z/', $s) === 1;
assert($isPin('411001') && !$isPin('011001') && !$isPin('4110012'));

// 2. The decimal part is optional. (?:...) groups without capturing.
preg_match_all('/\d+(?:\.\d{2})?/', 'Tea 20.50, cake 65, water 15.00', $m);
assert($m[0] === ['20.50', '65', '15.00']);

// 3. Put an underscore before each capital, then make it lower case.
$snake = strtolower(preg_replace('/(?<!\A)[A-Z]/', '_$0', 'userFirstName'));
assert($snake === 'user_first_name');

// 4. Anything that isn't a letter or a digit becomes a dash.
function slug(string $title): string
{
    return trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', mb_strtolower($title)), '-');
}
assert(slug('  Hello, Big -- World! ') === 'hello-big-world');
assert(slug('Café & Crème') === 'café-crème');

// 5. Quote each word, join them with |, and let a function make the stars.
function censor(string $text, array $words): string
{
    $list = implode('|', array_map(fn ($w) => preg_quote($w, '/'), $words));

    return preg_replace_callback("/\\b(?:$list)\\b/iu", fn ($m) => str_repeat('*', mb_strlen($m[0])), $text);
}
assert(censor('Darn, what the heck!', ['darn', 'heck']) === '****, what the ****!');

echo "All checks passed.\n";
