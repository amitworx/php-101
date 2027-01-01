<?php

declare(strict_types=1);

/** @param Closure(string): string $fetchRange asks the service for all endings of a prefix */
function timesLeaked(#[SensitiveParameter] string $password, Closure $fetchRange): int
{
    $hash = strtoupper(sha1($password));
    foreach (explode("\n", $fetchRange(substr($hash, 0, 5))) as $line) {
        [$ending, $count] = explode(':', trim($line)) + [1 => '0'];
        if (hash_equals(substr($hash, 5), $ending)) {
            return (int) $count;
        }
    }

    return 0;
}

// A pretend service. The real one is https://api.pwnedpasswords.com/range/...
$asked = [];
$service = function (string $prefix) use (&$asked): string {
    $asked[] = $prefix;
    $known = strtoupper(sha1('password1'));

    return str_repeat('0', 35) . ":3\r\n" . substr($known, 5) . ':4712';
};

echo timesLeaked('password1', $service), " times\n";
echo timesLeaked('seven green teapots', $service), " times\n";
echo 'The service learned only: ', $asked[0], "\n";
