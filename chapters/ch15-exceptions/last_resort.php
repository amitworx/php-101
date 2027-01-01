<?php

declare(strict_types=1);

set_exception_handler(function (Throwable $problem): void {
    $reference = substr(hash('xxh32', $problem->getMessage()), 0, 6);

    // In real life this goes to a log file. See Chapter 91.
    echo "[log] $reference ", $problem::class, ': ', $problem->getMessage(), "\n";

    echo "Something went wrong on our side. Please try again later.\n";
    echo "If you write to us, mention the number $reference.\n";
});

echo "Loading your orders...\n";
throw new RuntimeException('Could not connect to database "shop" as user "admin"');
