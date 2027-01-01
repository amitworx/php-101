<?php

declare(strict_types=1);

function summary(Countable&Traversable $things): string
{
    $text = count($things) . ' things:';
    foreach ($things as $thing) {
        $text .= " $thing";
    }

    return $text;
}

echo summary(new ArrayObject(['pen', 'book', 'lamp'])), "\n";
