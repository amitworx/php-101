<?php

declare(strict_types=1);

namespace Shop\Tests;

use Nyholm\Psr7\ServerRequest;
use PDO;
use PHPUnit\Framework\Attributes\TestWith;
use PHPUnit\Framework\TestCase;
use Shop\{Orders, SandboxPayments, WebhookSignature};
use Slim\App;

require_once __DIR__ . '/../src/api.php';

final class ShopApiTest extends TestCase
{
    private const string SECRET = 'whsec_test';

    private PDO $pdo;
    private SandboxPayments $payments;
    private App $api;
    private int $now = 1_800_000_000;

    protected function setUp(): void
    {
        $this->pdo = new PDO('sqlite::memory:');
        $this->pdo->exec((string) file_get_contents(__DIR__ . '/../schema.sql'));
        $this->pdo->exec("INSERT INTO products VALUES ('chair', 'Chair', 249900, 5), ('desk', 'Desk', 899900, 2), ('lamp', 'Lamp', 79900, 1)");
        $add = $this->pdo->prepare('INSERT INTO customers (name, token_hash) VALUES (?, ?)');
        foreach (['asha', 'ben'] as $name) {
            $add->execute([$name, hash('sha256', "token-$name")]);
        }
        $this->payments = new SandboxPayments(self::SECRET);
        $this->api = \Shop\makeApi($this->pdo, $this->payments, new WebhookSignature(self::SECRET), fn (): int => $this->now);
    }

    public function testPagesThroughTheCatalogue(): void
    {
        [, $first] = $this->send('GET', '/products?size=2');
        [, $second] = $this->send('GET', "/products?size=2&after=$first[next]");

        self::assertSame(['chair', 'desk'], array_column($first['products'], 'sku'));
        self::assertSame(['lamp'], array_column($second['products'], 'sku'));
        self::assertNull($second['next']);
    }

    public function testWeWorkOutThePriceOurselves(): void
    {
        [$status, $order] = $this->order(['lines' => [['sku' => 'chair', 'quantity' => 2, 'price' => 1]], 'total' => 1]);

        self::assertSame([201, 499800], [$status, $order['total']]);
    }

    public function testIfOneProductIsMissingNothingIsReserved(): void
    {
        [$status] = $this->order(['lines' => [['sku' => 'chair', 'quantity' => 1], ['sku' => 'lamp', 'quantity' => 2]]]);

        self::assertSame(409, $status);
        self::assertSame(5, $this->stock('chair'));
        self::assertSame(0, $this->pdo->query('SELECT COUNT(*) FROM orders')->fetchColumn());
    }

    public function testTheSameKeyGivesTheSameOrder(): void
    {
        [, $first] = $this->order(key: 'basket-0001');
        [, $second] = $this->order(key: 'basket-0001');
        [$other] = $this->order(['lines' => [['sku' => 'desk', 'quantity' => 1]]], key: 'basket-0001');

        self::assertSame($first, $second);
        self::assertSame(4, $this->stock('chair'));
        self::assertSame(422, $other);
    }

    public function testGoesOnAfterTheProviderWasDown(): void
    {
        $this->payments->isDown = true;
        [$status] = $this->order(key: 'basket-0001');
        $this->payments->isDown = false;
        [$again, $order] = $this->order(key: 'basket-0001');

        self::assertSame([503, 201], [$status, $again]);
        self::assertStringStartsWith('https://pay.example/', $order['payment_url']);
        self::assertSame(4, $this->stock('chair'), 'The chair was reserved only once');
    }

    public function testAFailedPaymentPutsTheGoodsBack(): void
    {
        $this->order();
        self::assertSame(4, $this->stock('chair'));

        self::assertSame('cancelled', $this->webhook('payment.failed'));
        self::assertSame(5, $this->stock('chair'));
        self::assertSame('needs a person', $this->webhook('payment.succeeded'), 'Paid after all, but too late');
    }

    public function testTheSameEventTwiceChangesNothing(): void
    {
        $this->order();

        self::assertSame('paid', $this->webhook('payment.succeeded', 'evt_1'));
        self::assertSame('already known', $this->webhook('payment.succeeded', 'evt_1'));
        self::assertSame('ignored', $this->webhook('payment.failed', 'evt_2'), 'A paid order is not cancelled');
        self::assertSame(4, $this->stock('chair'));
    }

    public function testRefusesOldAndForgedWebhooks(): void
    {
        $this->order();
        $paymentId = $this->pdo->query('SELECT payment_id FROM orders')->fetchColumn();
        [$body, $signature] = $this->payments->webhook($paymentId, 'payment.succeeded', $this->now - 3600);
        [$old] = $this->send('POST', '/webhooks/payments', $body, ['Signature' => $signature]);
        [$body, $signature] = $this->payments->webhook($paymentId, 'payment.failed', $this->now);
        [$changed] = $this->send('POST', '/webhooks/payments', str_replace('failed', 'succeeded', $body), ['Signature' => $signature]);

        self::assertSame([400, 400], [$old, $changed]);
    }

    public function testNobodySeesTheOrdersOfOthers(): void
    {
        $this->order();

        self::assertSame(200, $this->send('GET', '/orders/1')[0]);
        self::assertSame(404, $this->send('GET', '/orders/1', headers: ['Authorization' => 'Bearer token-ben'])[0]);
        self::assertSame(401, $this->send('GET', '/orders/1', headers: ['Authorization' => 'Bearer wrong'])[0]);
    }

    public function testUnpaidOrdersAreCancelledInTime(): void
    {
        $this->order();
        $orders = new Orders($this->pdo);

        self::assertSame(0, $orders->cancelUnpaidBefore($this->now - 1800));
        self::assertSame(1, $orders->cancelUnpaidBefore($this->now + 1));
        self::assertSame(5, $this->stock('chair'));
    }

    #[TestWith(['not json'])]
    #[TestWith(['{"lines": []}'])]
    #[TestWith(['{"lines": [{"sku": "chair", "quantity": -1}]}'])]
    #[TestWith(['{"lines": [{"sku": "chair", "quantity": "2"}]}'])]
    #[TestWith(['{"lines": ["chair"]}'])]
    public function testRefusesNonsense(string $body): void
    {
        self::assertSame(422, $this->send('POST', '/orders', $body, ['Idempotency-Key' => 'basket-0001'])[0]);
    }

    /**
     * @param array<string, mixed> $order
     * @return array{int, array<string, mixed>}
     */
    private function order(array $order = ['lines' => [['sku' => 'chair', 'quantity' => 1]]], string $key = 'basket-9999'): array
    {
        return $this->send('POST', '/orders', json_encode($order, JSON_THROW_ON_ERROR), ['Idempotency-Key' => $key]);
    }

    private function webhook(string $type, ?string $eventId = null): string
    {
        $paymentId = $this->pdo->query('SELECT payment_id FROM orders')->fetchColumn();
        [$body, $signature] = $this->payments->webhook($paymentId, $type, $this->now, $eventId);

        return $this->send('POST', '/webhooks/payments', $body, ['Signature' => $signature])[1]['result'];
    }

    private function stock(string $sku): int
    {
        return $this->pdo->query("SELECT stock FROM products WHERE sku = '$sku'")->fetchColumn();
    }

    /**
     * @param array<string, string> $headers
     * @return array{int, array<string, mixed>}
     */
    private function send(string $method, string $path, string $body = '', array $headers = []): array
    {
        $response = $this->api->handle(new ServerRequest($method, $path, ['Authorization' => 'Bearer token-asha', ...$headers], $body));

        return [$response->getStatusCode(), json_decode((string) $response->getBody(), true, flags: JSON_THROW_ON_ERROR)];
    }
}
