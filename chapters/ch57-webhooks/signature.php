<?php

declare(strict_types=1);

require __DIR__ . '/src/Signature.php';

$signature = new Signature(['the-shared-secret']);
$body = '{"id": "evt_1", "type": "payment.succeeded"}';
$header = $signature->header($body, time: 1000);
echo substr($header, 0, 30), "...\n";

$tries = [
    'genuine' => [$body, $header, 1010],
    'changed' => [str_replace('evt_1', 'evt_2', $body), $header, 1010],
    'recorded' => [$body, $header, 9000],
    'without' => [$body, '', 1010],
];
foreach ($tries as $name => [$text, $head, $now]) {
    try {
        $signature->verify($text, $head, $now);
        echo "$name: accepted\n";
    } catch (BadSignature $problem) {
        echo "$name: {$problem->getMessage()}\n";
    }
}
