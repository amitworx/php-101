<?php

declare(strict_types=1);

// 1. a) htmlspecialchars  b) http_build_query, then htmlspecialchars  c) json_encode with the HEX options
//    d) proc_open with a list  e) a list of allowed columns

// 2. Everything is escaped, unless the type says that it's safe.
final readonly class SafeHtml
{
    public function __construct(public string $html) {}
}
/** @param array<string, string|SafeHtml> $values */
function html(string $template, array $values): string
{
    return (string) preg_replace_callback('/\{(\w+)\}/', function (array $m) use ($values): string {
        $value = $values[$m[1]] ?? throw new InvalidArgumentException("There's no value for {$m[1]}.");

        return $value instanceof SafeHtml ? $value->html : htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    }, $template);
}
assert(html('<p>{name}{mark}</p>', ['name' => '<Asha>', 'mark' => new SafeHtml('<b>!</b>')]) === '<p>&lt;Asha&gt;<b>!</b></p>');

// 3. Exactly one slash at the start, and no backslash, which some browsers read as a slash.
function redirectTarget(string $wish): string
{
    return preg_match('~^/(?![/\\\\])[^\x00-\x20\\\\]*$~D', $wish) === 1 ? $wish : '/';
}
assert(redirectTarget('/orders/17?tab=2') === '/orders/17?tab=2' && redirectTarget('/') === '/');
foreach (['//evil.example', 'https://evil.example', '/\\evil.example', "/a\nSet-Cookie: x", 'javascript:alert(1)', ''] as $bad) {
    assert(redirectTarget($bad) === '/');
}

// 4. The tag is allowed, and so its attributes stay, with the script in them.
$comment = '<b onmouseover="alert(1)">Hi</b>';
assert(strip_tags($comment, '<b>') === $comment);

echo "All checks passed.\n";
