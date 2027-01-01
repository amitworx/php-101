<?php

declare(strict_types=1);

require __DIR__ . '/../../vendor/autoload.php';
require __DIR__ . '/src/JsonLogger.php';

$logger = new JsonLogger(
    fopen('php://output', 'w'),
    ['release' => '3f9ac21', 'request' => 'a1b2c3'],
    fn (): string => '2027-01-15T10:00:00Z', // a fixed time, for the book
);

$logger->info('Order placed', ['order' => 7, 'total' => 79900]);
$logger->warning('Login failed', ['user' => 12, 'password' => 'summer2027']);
try {
    throw new RuntimeException('Timeout after 3 s');
} catch (RuntimeException $problem) {
    $logger->error('Payment failed', ['order' => 7, 'exception' => $problem]);
}
