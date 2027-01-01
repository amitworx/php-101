<?php

declare(strict_types=1);

set_error_handler(function (int $level, string $message, string $file, int $line): bool {
    throw new ErrorException($message, severity: $level, filename: $file, line: $line);
});

try {
    echo "You pay: $totl\n";
} catch (ErrorException $problem) {
    echo 'Caught: ', $problem->getMessage(), ' in line ', $problem->getLine(), "\n";
}
