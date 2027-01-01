<?php

declare(strict_types=1);

function bake(int $minutes): string
{
    echo "Oven on.\n";

    try {
        if ($minutes > 60) {
            throw new RuntimeException('It burned.');
        }

        return "A cake after $minutes minutes.";
    } finally {
        echo "Oven off.\n";
    }
}

echo bake(40), "\n";

try {
    echo bake(90), "\n";
} catch (RuntimeException $problem) {
    echo $problem->getMessage(), "\n";
}
