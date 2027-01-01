<?php

declare(strict_types=1);

$csv = <<<CSV
    name,price,description
    Lamp,799,Warm light
    "Desk, small",4500,"Called ""The Thinker"""
    CSV;

$stream = fopen('php://memory', 'r+b');
fwrite($stream, $csv);
rewind($stream);

$header = fgetcsv($stream, escape: '');
while (($row = fgetcsv($stream, escape: '')) !== false) {
    $product = array_combine($header, $row);
    echo $product['name'], ' | ', (int) $product['price'] * 2, ' | ', $product['description'], "\n";
}
fclose($stream);
