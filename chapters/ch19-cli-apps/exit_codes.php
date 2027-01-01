<?php

declare(strict_types=1);

$php = escapeshellarg(PHP_BINARY);

foreach (['exit(0);', 'exit(3);', 'throw new Exception("oops");'] as $code) {
    exec("$php -d display_errors=0 -d log_errors=0 -r " . escapeshellarg($code), $output, $exitCode);
    echo str_pad($code, 30), " => exit code $exitCode\n";
}
