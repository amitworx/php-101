<?php

declare(strict_types=1);

function makeTea(string $kind = 'Assam', int $sugar = 1, bool $milk = true): string
{
    $text = "$kind tea, $sugar sugar";

    return $milk ? "$text, with milk" : "$text, black";
}

echo makeTea(), "\n";
echo makeTea('Darjeeling'), "\n";
echo makeTea('Darjeeling', 0, false), "\n";
