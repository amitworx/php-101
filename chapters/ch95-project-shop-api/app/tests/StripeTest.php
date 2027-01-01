<?php

declare(strict_types=1);

namespace Shop\Tests;

use GuzzleHttp\{Client, HandlerStack, Middleware};
use GuzzleHttp\Exception\ConnectException;
use GuzzleHttp\Handler\MockHandler;
use GuzzleHttp\Psr7\{Request, Response};
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Shop\{Problem, StripePayments, StripeWebhook, WebhookSignature};

require_once __DIR__ . '/../src/Stripe.php';

/** Nothing here talks to Stripe: the answers are prepared. */
final class StripeTest extends TestCase
{
    private const int NOW = 1_800_000_000;

    /** @var array<int, array<string, mixed>> */
    private array $sent = [];

    public function testAsksForAPaymentPage(): void
    {
        $payment = $this->stripe(new Response(200, [], '{"id": "cs_test_1", "url": "https://pay.example/1"}'))->start(7, 79900);

        $request = $this->sent[0]['request'];
        parse_str((string) $request->getBody(), $form);
        self::assertSame(['cs_test_1', 'https://pay.example/1'], [$payment->id, $payment->url]);
        self::assertSame('shop-a-order-7', $request->getHeaderLine('Idempotency-Key'));
        self::assertSame('79900', $form['line_items'][0]['price_data']['unit_amount']);
    }

    public function testRefusesALiveKey(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        new StripePayments(new Client(), 'sk_live_not_a_real_key', 'shop-a', 'https://shop.example');
    }

    public function testIfStripeIsBusyTheCustomerMayTryAgain(): void
    {
        $this->expectErrorLog();
        foreach ([new Response(500), new Response(429), new ConnectException('down', new Request('POST', '/'))] as $answer) {
            try {
                $this->stripe($answer)->start(7, 79900);
                self::fail('There should be a problem');
            } catch (Problem $problem) {
                self::assertSame(503, $problem->status);
            }
        }
    }

    public function testOurOwnMistakesAreNotShownToTheCustomer(): void
    {
        $this->expectException(\RuntimeException::class);
        $this->expectExceptionMessage('Stripe said 400: No such currency');
        $this->stripe(new Response(400, [], '{"error": {"message": "No such currency"}}'))->start(7, 79900);
    }

    public function testKnowsGenuineWebhooks(): void
    {
        $webhook = new StripeWebhook('whsec_test');
        $good = WebhookSignature::sign('{}', self::NOW, 'whsec_test');
        $bad = str_repeat('0', 64);

        self::assertTrue($webhook->isGenuine('{}', 't=' . self::NOW . ",v1=$good,v0=$bad", self::NOW));
        self::assertTrue($webhook->isGenuine('{}', 't=' . self::NOW . ",v1=$bad,v1=$good", self::NOW), 'While a secret is changed, there are two');
        self::assertFalse($webhook->isGenuine('{}', 't=' . self::NOW . ",v1=$bad,v0=$good", self::NOW), 'Only v1 counts');
        self::assertFalse($webhook->isGenuine('{"a":1}', 't=' . self::NOW . ",v1=$good", self::NOW));
        self::assertFalse($webhook->isGenuine('{}', 't=' . self::NOW . ",v1=$good", self::NOW + 301));
        self::assertFalse($webhook->isGenuine('{}', '', self::NOW));
    }

    #[TestWith(['checkout.session.completed', 'paid', true])]
    #[TestWith(['checkout.session.completed', 'unpaid', null])]
    #[TestWith(['checkout.session.async_payment_succeeded', 'paid', true])]
    #[TestWith(['checkout.session.expired', 'unpaid', false])]
    #[TestWith(['customer.created', 'unpaid', null])]
    public function testTranslatesTheEvents(string $type, string $paymentStatus, ?bool $succeeded): void
    {
        $news = (new StripeWebhook('whsec_test'))->read(json_encode([
            'id' => 'evt_1',
            'type' => $type,
            'data' => ['object' => ['id' => 'cs_test_1', 'payment_status' => $paymentStatus, 'amount_total' => 79900]],
        ], JSON_THROW_ON_ERROR));

        self::assertSame($succeeded === null ? null
            : ['event' => 'evt_1', 'payment' => 'cs_test_1', 'succeeded' => $succeeded, 'amount' => 79900], $news);
    }

    private function stripe(Response|\Throwable $answer): StripePayments
    {
        $stack = HandlerStack::create(new MockHandler([$answer]));
        $stack->push(Middleware::history($this->sent));

        return new StripePayments(new Client(['handler' => $stack]), 'sk_test_not_a_real_key', 'shop-a', 'https://shop.example');
    }
}
