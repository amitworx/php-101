<?php

declare(strict_types=1);

function pancakes(): Generator
{
    echo "(heating the pan)\n";
    yield 'first pancake';
    echo "(more batter)\n";
    yield 'second pancake';
    echo "(washing up)\n";
}

$kitchen = pancakes();
echo "Nothing has happened yet.\n";

foreach ($kitchen as $pancake) {
    echo "Eating the $pancake.\n";
}
