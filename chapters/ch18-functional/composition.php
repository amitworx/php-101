<?php

declare(strict_types=1);

function compose(callable ...$steps): Closure
{
    return fn (mixed $value): mixed => array_reduce(
        $steps,
        fn (mixed $carry, callable $step): mixed => $step($carry),
        $value,
    );
}

$clean = compose(
    trim(...),
    mb_strtolower(...),
    fn (string $s): string => preg_replace('/\s+/', ' ', $s),
);

$toTag = compose($clean, fn (string $s): string => '#' . str_replace(' ', '', ucwords($s)));

echo $clean("  Masala    CHAI "), "\n";
echo $toTag("  Masala    CHAI "), "\n";
