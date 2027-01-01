<?php

declare(strict_types=1);

$name = 'Tenzin';
$total = 1250;

$email = <<<TEXT
    Dear $name,

    thank you for your order "Winter Jacket".
    You paid {$total} rupees.
    TEXT;

echo $email, "\n\n";

$code = <<<'CODE'
    Nothing is replaced here: $name stays $name.
    CODE;

echo $code, "\n";
