<?php

declare(strict_types=1);

/** The same person gets the same code, and without the key nobody can get back to the person. */
function pseudonym(string $email, #[SensitiveParameter] string $key): string
{
    return substr(hash_hmac('sha256', mb_strtolower(trim($email)), $key), 0, 12);
}

function shortIp(string $ip): string
{
    $bytes = (string) inet_pton($ip);
    $keep = strlen($bytes) === 4 ? 3 : 6;

    return (string) inet_ntop(str_pad(substr($bytes, 0, $keep), strlen($bytes), "\0"));
}

$key = 'the-key-for-january';
$visits = ['asha@example.com', 'ben@example.com', 'Asha@example.com '];
echo count(array_unique(array_map(fn (string $mail): string => pseudonym($mail, $key), $visits))), " different people\n";
echo shortIp('203.0.113.77'), ' and ', shortIp('2001:db8:1234:5678::9'), "\n";
