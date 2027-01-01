<?php

declare(strict_types=1);

function printLine(int $width): void
{
    echo str_repeat('-', $width), "\n";
}

printLine(10);
printLine(20);
