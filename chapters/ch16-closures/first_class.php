<?php

declare(strict_types=1);

$names = [' asha ', 'BEN', ' Chitra'];

$clean = array_map(trim(...), $names);
$clean = array_map(strtolower(...), $clean);
$clean = array_map(ucfirst(...), $clean);
echo implode(', ', $clean), "\n";

function isShort(string $name): bool
{
    return strlen($name) <= 4;
}

echo implode(', ', array_filter($clean, isShort(...))), "\n";

$formatter = new NumberFormatter('en_IN', NumberFormatter::DECIMAL);
echo implode(' | ', array_map($formatter->format(...), [1500, 2500000])), "\n";
