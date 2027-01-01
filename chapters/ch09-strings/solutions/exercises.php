<?php

declare(strict_types=1);

// 1. mb_substr takes the first letter, even if it's an é.
function initials(string $name): string
{
    $letters = '';
    foreach (explode(' ', trim($name)) as $part) {
        $letters .= mb_strtoupper(mb_substr($part, 0, 1));
    }

    return $letters;
}
assert(initials('asha rani devi') === 'ARD' && initials('émile zola') === 'ÉZ');

// 2. Tidy first, then replace. Chapter 12 has a stronger version.
function slug(string $title): string
{
    return str_replace(' ', '-', mb_strtolower(trim($title)));
}
assert(slug('  Hello Big World ') === 'hello-big-world');

// 3. %2d keeps the numbers in a straight column.
$lines = [];
for ($i = 1; $i <= 10; $i++) {
    $lines[] = sprintf('%2d x 7 = %2d', $i, $i * 7);
}
assert($lines[0] === ' 1 x 7 =  7' && $lines[9] === '10 x 7 = 70');

// 4. Split at the @, keep one letter, add stars.
function hideEmail(string $email): string
{
    [$name, $domain] = explode('@', $email);

    return mb_substr($name, 0, 1) . str_repeat('*', mb_strlen($name) - 1) . "@$domain";
}
assert(hideEmail('rahul@example.com') === 'r****@example.com');

// 5. The special signs become codes.
assert(htmlspecialchars('5 > 3 & 2 < 4') === '5 &gt; 3 &amp; 2 &lt; 4');

echo "All checks passed.\n";
