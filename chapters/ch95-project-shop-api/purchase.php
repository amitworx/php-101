<?php

declare(strict_types=1);

require __DIR__ . '/app/src/api.php';

use Nyholm\Psr7\ServerRequest;
use Shop\{SandboxPayments, WebhookSignature};

$pdo = new PDO('sqlite::memory:');
$pdo->exec(file_get_contents(__DIR__ . '/app/schema.sql'));
$pdo->exec("INSERT INTO products VALUES ('chair', 'Chair', 249900, 5), ('lamp', 'Desk lamp', 79900, 1)");
$pdo->prepare('INSERT INTO customers VALUES (1, ?, ?)')->execute(['Asha', hash('sha256', 'token-of-asha')]);

$payments = new SandboxPayments('whsec_only_for_the_book');
$api = Shop\makeApi($pdo, $payments, new WebhookSignature('whsec_only_for_the_book'), fn (): int => 1_800_000_000);

$send = function (string $method, string $path, string $body = '', array $headers = []) use ($api): array {
    $response = $api->handle(new ServerRequest($method, $path, ['Authorization' => 'Bearer token-of-asha', ...$headers], $body));
    echo "$method $path\n  {$response->getStatusCode()} {$response->getBody()}\n";

    return json_decode((string) $response->getBody(), true);
};

$send('GET', '/products?size=1');
$basket = '{"lines": [{"sku": "lamp", "quantity": 1}]}';
$send('POST', '/orders', $basket, ['Idempotency-Key' => 'basket-0001']);
$send('POST', '/orders', $basket, ['Idempotency-Key' => 'basket-0001']); // the connection broke, so once more
$send('POST', '/orders', $basket, ['Idempotency-Key' => 'basket-0002']); // the last lamp is gone

$paymentId = $pdo->query('SELECT payment_id FROM orders')->fetchColumn();
[$body, $signature] = $payments->webhook($paymentId, 'payment.succeeded', 1_800_000_000);
$send('POST', '/webhooks/payments', $body, ['Signature' => 't=1800000000,v1=' . str_repeat('0', 64)]);
$send('POST', '/webhooks/payments', $body, ['Signature' => $signature]);
$send('POST', '/webhooks/payments', $body, ['Signature' => $signature]);
$send('GET', '/orders/1');
