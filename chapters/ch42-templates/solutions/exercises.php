<?php

declare(strict_types=1);

require __DIR__ . '/../src/View.php';

// 1. Two places, two kinds of care.
function userCard(string $name, ?string $website): string
{
    $card = '<h2>' . e($name) . '</h2>';
    if ($website !== null && preg_match('~^https?://~i', $website) === 1) {
        $card .= '<a href="' . e($website) . '" rel="nofollow ugc">Website</a>';
    }

    return $card;
}
assert(userCard('A & B', null) === '<h2>A &amp; B</h2>');
assert(!str_contains(userCard('A', 'javascript:alert(1)'), 'href'));
assert(str_contains(userCard('A', 'https://a.example/?a=1&b=2'), 'a=1&amp;b=2"'));

// 2. There are no quotation marks around the attribute. A space in $class would start a new attribute,
//    such as onmouseover=...

// 3. The first page has no "Previous", and the last has no "Next".
function pagination(int $page, int $pages, string $path): string
{
    $link = fn (int $n, string $text, string $rel): string
        => sprintf('<a href="%s" rel="%s">%s</a>', e("$path?page=$n"), $rel, $text);

    return implode(' ', array_filter([
        $page > 1 ? $link($page - 1, 'Previous', 'prev') : null,
        "Page $page of $pages",
        $page < $pages ? $link($page + 1, 'Next', 'next') : null,
    ]));
}
assert(pagination(1, 1, '/p') === 'Page 1 of 1');
assert(str_contains(pagination(2, 3, '/p'), 'page=1') && str_contains(pagination(2, 3, '/p'), 'page=3'));

// 4. Every value is escaped, and the template text itself is ours.
/** @param array<string, string|int> $values */
function fillText(string $text, array $values): string
{
    return preg_replace_callback('/\{(\w+)\}/', fn (array $m): string => array_key_exists($m[1], $values)
        ? e($values[$m[1]])
        : throw new OutOfBoundsException("No value for {{$m[1]}}."), $text);
}
assert(fillText('<b>{name}</b> is {age}', ['name' => '<i>Jo</i>', 'age' => 30]) === '<b>&lt;i&gt;Jo&lt;/i&gt;</b> is 30');
try {
    fillText('{oops}', []);
    assert(false);
} catch (OutOfBoundsException $problem) {
    assert($problem->getMessage() === 'No value for {oops}.');
}

echo "All checks passed.\n";
