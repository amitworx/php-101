<?php

declare(strict_types=1);

/** @return Generator<int, array<string, string>> */
function csvRows(string $path): Generator
{
    $file = fopen($path, 'rb');
    try {
        $header = fgetcsv($file, escape: '');
        while (($row = fgetcsv($file, escape: '')) !== false) {
            yield array_combine($header, $row);
        }
    } finally {
        fclose($file);
    }
}

$path = __DIR__ . '/out_sales.csv';
file_put_contents($path, "city,amount\nPune,500\nDelhi,900\nPune,250\n");

$total = 0;
foreach (csvRows($path) as $row) {
    if ($row['city'] === 'Pune') {
        $total += (int) $row['amount'];
    }
}
echo "Pune: $total\n";
unlink($path);
