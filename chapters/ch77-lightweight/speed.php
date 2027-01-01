<?php

declare(strict_types=1);

/** @return array<string, int> time in milliseconds */
function request(int $framework): array
{
    return ['framework' => $framework, 'database' => 45, 'other service' => 80, 'own code' => 10];
}

foreach (['small' => 2, 'big' => 15] as $size => $milliseconds) {
    $parts = request($milliseconds);
    $total = array_sum($parts);
    printf("%-5s framework: %3d ms in total, %4.1f %% of it in the framework\n", $size, $total, $milliseconds / $total * 100);
}
