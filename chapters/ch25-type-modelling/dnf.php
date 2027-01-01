<?php

declare(strict_types=1);

function summary((Countable&Traversable)|array|null $items): string
{
    if ($items === null || count($items) === 0) {
        return 'nothing';
    }
    $names = is_array($items) ? $items : iterator_to_array($items, false);

    return count($items) . ': ' . implode(', ', $names);
}

echo summary(['tea', 'milk']), "\n";
echo summary(new ArrayObject(['salt'])), "\n";
echo summary(null), "\n";
