<?php

declare(strict_types=1);

$path = sys_get_temp_dir() . '/php101-import.lock';
$lock = fopen($path, 'c');
if (!flock($lock, LOCK_EX | LOCK_NB)) {
    fwrite(STDERR, "The last run is still busy. I'll skip this one.\n");
    exit(0);
}
echo "Importing...\n";

// A second run, while the first one still holds the lock:
$second = fopen($path, 'c');
var_dump(flock($second, LOCK_EX | LOCK_NB));

flock($lock, LOCK_UN);
