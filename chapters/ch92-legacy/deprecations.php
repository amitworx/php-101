<?php

declare(strict_types=1);

/** @var array<string, int> $letters */
$letters = [];
set_error_handler(function (int $level, string $message, string $file, int $line) use (&$letters): bool {
    $key = basename($file) . ":$line $message";
    $letters[$key] = ($letters[$key] ?? 0) + 1;

    return true;
}, E_DEPRECATED | E_USER_DEPRECATED);

final class OldCustomer {}

#[Deprecated('use fullName() instead', since: '3.2')]
function getName(): string
{
    return 'Asha';
}

for ($i = 0; $i < 3; $i++) {
    $customer = new OldCustomer();
    $customer->nickname = 'Ash'; // this property was never declared
}
getName();

foreach ($letters as $letter => $times) {
    echo "$times x $letter\n";
}
