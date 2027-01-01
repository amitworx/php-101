<?php

declare(strict_types=1);

// 1. 137 minutes is 2 hours and 17 minutes.
assert(intdiv(137, 60) === 2 && 137 % 60 === 17);

// 2. Only the first one. Since PHP 8, 'abc' == 0 is false.
assert(('10' == 10.0) === true);
assert(('10' === '10.0') === false);
assert((0 === false) === false);
assert(('abc' == 0) === false);

// 3. One of the two reasons is enough.
$isFree = fn (int $order, bool $isMember): bool => $order >= 1000 || $isMember;
assert($isFree(1000, false) && $isFree(10, true) && !$isFree(999, false));

// 4. Missing values are what ?? is for.
$_GET = [];
$page = $_GET['page'] ?? 1;
assert($page === 1);

// 5. Compare the length first and then the word.
$words = ['pear', 'fig', 'apple', 'kiwi'];
usort($words, fn ($a, $b) => [strlen($a), $a] <=> [strlen($b), $b]);
assert($words === ['fig', 'kiwi', 'pear', 'apple']);

echo "All checks passed.\n";
