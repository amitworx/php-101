<?php

declare(strict_types=1);

// Try: echo hello | php upper.php
$lines = 0;
while (($line = fgets(STDIN)) !== false) {
    fwrite(STDOUT, mb_strtoupper($line));
    $lines++;
}
fwrite(STDERR, "$lines lines done\n");
