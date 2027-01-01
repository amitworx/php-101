<?php

declare(strict_types=1);

require __DIR__ . '/src/Problem.php';

/** @return array{int, string, string} status, content type and body */
function placeOrder(string $contentType, string $body): array
{
    try {
        if (!str_starts_with(strtolower($contentType), 'application/json')) {
            $problem = new Problem(415, 'media-type', 'Please send application/json.');
        } elseif (strlen($body) > 100_000) {
            $problem = new Problem(413, 'too-large', 'The body is too large.');
        } else {
            $order = NewOrder::fromJson($body);

            return [201, 'application/json', json_encode(['data' => ['id' => 1, 'lines' => count($order->lines)]], JSON_THROW_ON_ERROR)];
        }
    } catch (Throwable $error) {
        $problem = Problem::from($error, bin2hex(random_bytes(4)));
    }

    return [$problem->status, 'application/problem+json', json_encode($problem, JSON_THROW_ON_ERROR)];
}

$good = '{"email": "asha@example.com", "lines": [{"product_id": 3, "quantity": 2}]}';
echo implode(' | ', placeOrder('application/json', $good)), "\n";
echo placeOrder('text/plain', $good)[0], "\n";
echo placeOrder('application/json; charset=utf-8', 'hello')[0], "\n";
echo placeOrder('application/json', str_repeat(' ', 200_000))[0], "\n";
