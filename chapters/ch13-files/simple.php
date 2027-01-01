<?php

declare(strict_types=1);

$file = __DIR__ . '/out_notes.txt';

file_put_contents($file, "Buy milk\nCall Anand\n");
file_put_contents($file, "Water the plants\n", FILE_APPEND);

echo file_get_contents($file);

$lines = file($file, FILE_IGNORE_NEW_LINES);
echo count($lines), ' notes, the last one is "', $lines[2], "\"\n";

unlink($file);
var_dump(file_exists($file));
