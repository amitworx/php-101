<?php

declare(strict_types=1);

$path = __DIR__ . '/out_log.txt';

$out = fopen($path, 'wb');
for ($i = 1; $i <= 50_000; $i++) {
    fwrite($out, "line $i " . ($i % 10_000 === 0 ? 'ERROR' : 'ok') . "\n");
}
fclose($out);

$in = fopen($path, 'rb');
$errors = [];
while (($line = fgets($in)) !== false) {
    if (str_contains($line, 'ERROR')) {
        $errors[] = trim($line);
    }
}
fclose($in);

echo number_format(filesize($path)), " bytes read\n";
echo implode("\n", $errors), "\n";
unlink($path);
