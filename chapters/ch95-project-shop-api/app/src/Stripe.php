<?php

declare(strict_types=1);

namespace Shop;

use GuzzleHttp\Psr7\{Request, Utils};
use Psr\Http\Client\{ClientExceptionInterface, ClientInterface};

require_once __DIR__ . '/api.php';

/** Starts payments at Stripe, in test mode only. */
final readonly class StripePayments implements PaymentProvider
{
    /** @param string $shop goes into the key, so that two shops with an order 1 stay apart */
    public function __construct(
        private ClientInterface $http,
        #[\SensitiveParameter] private string $key,
        private string $shop,
        private string $website,
    ) {
        if (!str_starts_with($key, 'sk_test_')) {
            throw new \InvalidArgumentException('This is not a test key. Please use one that starts with sk_test_.');
        }
    }

    public function start(int $orderId, int $amount): Payment
    {
        $form = http_build_query([
            'mode' => 'payment',
            'client_reference_id' => "$this->shop-$orderId",
            'success_url' => "$this->website/thank-you",
            'line_items' => [[
                'quantity' => 1,
                'price_data' => [
                    'currency' => 'inr',
                    'unit_amount' => $amount, // in paise, as in our database
                    'product_data' => ['name' => "Order $orderId"],
                ],
            ]],
        ]);
        $request = new Request('POST', 'https://api.stripe.com/v1/checkout/sessions', [
            'Authorization' => "Bearer $this->key",
            'Content-Type' => 'application/x-www-form-urlencoded',
            'Idempotency-Key' => "$this->shop-order-$orderId",
            'Stripe-Version' => '2026-12-16.endive',
        ], Utils::streamFor($form));

        try {
            $response = $this->http->sendRequest($request);
        } catch (ClientExceptionInterface $problem) {
            error_log($problem->getMessage()); // for us: the customer can't do anything about it

            throw new Problem(503, 'The payment provider does not answer. Please try again with the same key.');
        }
        $status = $response->getStatusCode();
        if ($status === 429 || $status >= 500) {
            throw new Problem(503, 'The payment provider is busy. Please try again with the same key.');
        }
        $answer = json_decode((string) $response->getBody(), true, flags: JSON_THROW_ON_ERROR);
        if ($status !== 200) {
            // Our mistake, not the customer's: it goes to the log, and the customer sees "500"
            throw new \RuntimeException("Stripe said $status: " . ($answer['error']['message'] ?? 'no reason given'));
        }

        return new Payment($answer['id'], $answer['url']);
    }
}

/** Reads what Stripe tells us, and translates it into our own words. */
final readonly class StripeWebhook
{
    private const int TOLERANCE_SECONDS = 300;

    public function __construct(#[\SensitiveParameter] private string $secret) {}

    public function isGenuine(string $body, string $header, int $now): bool
    {
        // For example: t=1800000000,v1=5257a8...,v1=7d1e0c...
        preg_match('/(?:^|,)t=(\d{1,12})(?:,|$)/D', $header, $time);
        preg_match_all('/(?:^|,)v1=([0-9a-f]{64})(?=,|$)/D', $header, $signatures);
        if ($time === [] || abs($now - (int) $time[1]) > self::TOLERANCE_SECONDS) {
            return false;
        }
        $expected = WebhookSignature::sign($body, (int) $time[1], $this->secret);

        return array_any($signatures[1], fn (string $one): bool => hash_equals($expected, $one));
    }

    /** @return ?array{event: string, payment: string, succeeded: bool, amount: int} null if it isn't about our money */
    public function read(string $body): ?array
    {
        $event = json_decode($body, true, flags: JSON_THROW_ON_ERROR);
        $session = $event['data']['object'];
        $succeeded = match ($event['type']) {
            // "completed" only means that the form is done. With some ways to pay, the money comes later.
            'checkout.session.completed' => $session['payment_status'] === 'paid' ? true : null,
            'checkout.session.async_payment_succeeded' => true,
            'checkout.session.async_payment_failed', 'checkout.session.expired' => false,
            default => null,
        };

        return $succeeded === null ? null : [
            'event' => $event['id'],
            'payment' => $session['id'],
            'succeeded' => $succeeded,
            'amount' => $session['amount_total'],
        ];
    }
}
