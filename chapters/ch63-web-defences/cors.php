<?php

declare(strict_types=1);

/** @return array<string, string> */
function corsHeaders(?string $origin, string $method): array
{
    $allowed = ['https://app.example', 'https://admin.example'];
    $headers = ['Vary' => 'Origin'];
    if ($origin === null || !in_array($origin, $allowed, true)) {
        return $headers;
    }
    $headers += ['Access-Control-Allow-Origin' => $origin, 'Access-Control-Allow-Credentials' => 'true'];
    if ($method === 'OPTIONS') { // the browser asks first
        $headers += [
            'Access-Control-Allow-Methods' => 'GET, POST, PATCH, DELETE',
            'Access-Control-Allow-Headers' => 'Content-Type, Authorization',
            'Access-Control-Max-Age' => '600',
        ];
    }

    return $headers;
}

echo json_encode(corsHeaders('https://app.example', 'GET'), JSON_UNESCAPED_SLASHES), "\n";
echo json_encode(corsHeaders('https://cats.example', 'GET'), JSON_UNESCAPED_SLASHES), "\n";
