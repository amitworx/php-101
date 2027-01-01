<?php

declare(strict_types=1);

// 1. a) CSRF  b) SSRF  c) path traversal  d) clickjacking

// 2. A semicolon would start a new rule.
/** @param array<string, list<string>> $rules */
function cspHeader(array $rules): string
{
    $parts = [];
    foreach ($rules as $name => $values) {
        foreach ($values as $value) {
            if (preg_match('/[;,\s]/', $value) === 1) {
                throw new InvalidArgumentException("\"$value\" isn't allowed here.");
            }
        }
        $parts[] = $name . ' ' . implode(' ', $values);
    }

    return implode('; ', $parts);
}
assert(cspHeader(['default-src' => ["'self'"], 'img-src' => ["'self'", 'https://cdn.example']])
    === "default-src 'self'; img-src 'self' https://cdn.example");
try {
    cspHeader(['img-src' => ["x; script-src *"]]);
    assert(false);
} catch (InvalidArgumentException) {
}

// 3. Check the signature first, and read the data only then.
/** @param array<string, mixed> $data */
function packSigned(array $data, string $secret): string
{
    $body = base64_encode(json_encode($data, JSON_THROW_ON_ERROR));

    return $body . '.' . hash_hmac('sha256', $body, $secret);
}
/** @return array<string, mixed>|null */
function unpackSigned(string $text, string $secret): ?array
{
    [$body, $signature] = explode('.', $text, 2) + ['', ''];

    return hash_equals(hash_hmac('sha256', $body, $secret), $signature)
        ? json_decode((string) base64_decode($body, true), true)
        : null;
}
$packed = packSigned(['theme' => 'dark'], 'secret');
assert(unpackSigned($packed, 'secret') === ['theme' => 'dark']);
assert(unpackSigned('x' . $packed, 'secret') === null && unpackSigned('', 'secret') === null && unpackSigned($packed, 'other') === null);

// 4. https://shop.example.evil.test/ is another host, and in https://shop.example@evil.test/ the first
//    part is only a user name. Compare the host, which parse_url gives you, as a whole.
foreach (['https://shop.example.evil.test/', 'https://shop.example@evil.test/'] as $url) {
    assert(str_starts_with($url, 'https://shop.example') && parse_url($url, PHP_URL_HOST) !== 'shop.example');
}

echo "All checks passed.\n";
