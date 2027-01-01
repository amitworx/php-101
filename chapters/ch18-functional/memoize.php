<?php

declare(strict_types=1);

function remember(callable $work): Closure
{
    $answers = [];

    return function (int|string ...$arguments) use ($work, &$answers): mixed {
        $key = json_encode($arguments);

        return $answers[$key] ??= $work(...$arguments);
    };
}

$slowDistance = function (string $from, string $to): int {
    echo "(asking the map for $from to $to)\n";

    return strlen($from) * 100 + strlen($to);
};

$distance = remember($slowDistance);

echo $distance('Pune', 'Goa'), "\n";
echo $distance('Pune', 'Goa'), "\n";
