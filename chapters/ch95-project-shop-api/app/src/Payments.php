<?php

declare(strict_types=1);

namespace Shop;

final readonly class Payment
{
    public function __construct(public string $id, public string $url) {}
}

interface PaymentProvider
{
    /** Calling this twice for the same order gives the same payment. */
    public function start(int $orderId, int $amount): Payment;
}

/** Plays the provider, for tests and for your own computer. No money moves. */
final class SandboxPayments implements PaymentProvider
{
    /** @var array<string, int> */
    private array $amounts = [];
    public bool $isDown = false;

    public function __construct(#[\SensitiveParameter] private readonly string $secret) {}

    public function start(int $orderId, int $amount): Payment
    {
        if ($this->isDown) {
            throw new Problem(503, 'The payment provider does not answer. Please try again with the same key.');
        }
        $id = 'pay_' . substr(hash('sha256', "sandbox-$orderId"), 0, 12);
        $this->amounts[$id] = $amount;

        return new Payment($id, "https://pay.example/$id");
    }

    /** @return array{string, string} the body and the signature, as the provider would send them */
    public function webhook(string $paymentId, string $type, int $now, ?string $eventId = null): array
    {
        $body = json_encode([
            'id' => $eventId ?? 'evt_' . bin2hex(random_bytes(6)),
            'type' => $type,
            'payment' => $paymentId,
            'amount' => $this->amounts[$paymentId],
        ], JSON_THROW_ON_ERROR);

        return [$body, "t=$now,v1=" . WebhookSignature::sign($body, $now, $this->secret)];
    }
}

final readonly class WebhookSignature
{
    private const int TOLERANCE_SECONDS = 300;

    public function __construct(#[\SensitiveParameter] private string $secret) {}

    public static function sign(string $body, int $time, #[\SensitiveParameter] string $secret): string
    {
        return hash_hmac('sha256', "$time.$body", $secret);
    }

    public function isValid(string $body, string $header, int $now): bool
    {
        return preg_match('/^t=(\d{1,12}),v1=([0-9a-f]{64})$/D', $header, $m) === 1
            && abs($now - (int) $m[1]) <= self::TOLERANCE_SECONDS
            && hash_equals(self::sign($body, (int) $m[1], $this->secret), $m[2]);
    }
}
