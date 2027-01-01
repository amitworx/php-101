<?php

declare(strict_types=1);

function describe(mixed $value): string
{
    return match (true) {
        is_int($value), is_float($value) => "the number $value",
        is_string($value) => "the text '$value'",
        is_array($value) => 'a list of ' . count($value),
        $value === null => 'nothing',
        default => 'something else: ' . get_debug_type($value),
    };
}

foreach ([42, 'tea', [1, 2, 3], null, true] as $value) {
    echo describe($value), "\n";
}
