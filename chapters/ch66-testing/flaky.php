<?php

// Output varies from run to run.
declare(strict_types=1);

function greetingNow(): string
{
    return (int) date('G') < 12 ? 'Good morning' : 'Good day';
}

function winnerNow(array $names): string
{
    return $names[array_rand($names)];
}

// These "tests" are right sometimes.
echo greetingNow() === 'Good morning' ? "ok\n" : "WRONG\n";
echo winnerNow(['Asha', 'Ben', 'Cleo']) === 'Asha' ? "ok\n" : "WRONG\n";
