<?php

// Output varies from run to run.
declare(strict_types=1);

foreach (['disable' => 'Without JIT', 'tracing' => 'With JIT'] as $mode => $title) {
    echo "$title\n";
    passthru(implode(' ', [
        escapeshellarg(PHP_BINARY),
        '-d opcache.enable_cli=1 -d opcache.jit_buffer_size=64M -d opcache.jit=' . $mode,
        escapeshellarg(__DIR__ . '/work.php'),
    ]));
}
