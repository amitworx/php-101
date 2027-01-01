<?php

declare(strict_types=1);

function lastItem(array $items): mixed
{
    if (function_exists('array_last')) {
        return array_last($items);
    }

    return $items === [] ? null : $items[array_key_last($items)];
}

echo lastItem(['a', 'b', 'c']), "\n";
var_dump(PHP_VERSION_ID >= 80400);
