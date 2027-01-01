<?php

declare(strict_types=1);

/** @param array<string, string> $headers in small letters */
function isForged(string $method, array $headers, string $ownOrigin): bool
{
    if (in_array($method, ['GET', 'HEAD', 'OPTIONS'], true)) {
        return false; // these must never change anything
    }
    if (isset($headers['sec-fetch-site'])) {
        return !in_array($headers['sec-fetch-site'], ['same-origin', 'none'], true);
    }

    return ($headers['origin'] ?? null) !== $ownOrigin; // older browsers
}

$shop = 'https://shop.example';
$tries = [
    'own form' => ['POST', ['sec-fetch-site' => 'same-origin', 'origin' => $shop]],
    'cat page' => ['POST', ['sec-fetch-site' => 'cross-site', 'origin' => 'https://cats.example']],
    'old browser' => ['POST', ['origin' => $shop]],
    'no information' => ['POST', []],
];
foreach ($tries as $name => [$method, $headers]) {
    echo str_pad($name, 16), isForged($method, $headers, $shop) ? 'refused' : 'accepted', "\n";
}
