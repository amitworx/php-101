<?php

declare(strict_types=1);

$savings = 1000;
$goal = 2000;
$years = 0;

while ($savings < $goal) {
    $savings *= 1.07;
    $years++;
}

echo "It takes $years years.\n";
