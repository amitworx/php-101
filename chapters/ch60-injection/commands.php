<?php

declare(strict_types=1);

$name = 'holiday.mp4; echo HACKED';

// A string is read by the shell, and the shell knows what ; means.
$dangerous = "convert-video $name";
echo $dangerous, "\n";

// A list goes straight to the program. There's no shell, and so there's no grammar.
$process = proc_open(
    [PHP_BINARY, '-r', 'echo count($argv) - 1, " argument: ", $argv[1];', '--', $name],
    [1 => ['pipe', 'w']],
    $pipes,
);
echo stream_get_contents($pipes[1]), "\n";
proc_close($process);
