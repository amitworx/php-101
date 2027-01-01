<?php

declare(strict_types=1);

// A parameter whose default is null should say so in its type: ?string $name
function greet(string $name = null): string
{
    return 'Hello ' . ($name ?? 'you');
}

echo greet(), "\n";
