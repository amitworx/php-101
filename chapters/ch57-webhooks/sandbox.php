<?php

declare(strict_types=1);

require __DIR__ . '/src/Signature.php';
require __DIR__ . '/src/Inbox.php';

/** A pretend payment service with pretend money. */
final class PaymentSandbox
{
    /** @var array<string, array{order: string, amount: int}> */
    private array $payments = [];

    public function __construct(private readonly Signature $signature) {}

    public function create(string $order, int $amount): string
    {
        $id = 'pay_' . (count($this->payments) + 1);
        $this->payments[$id] = ['order' => $order, 'amount' => $amount];

        return $id;
    }

    /** @return array{string, string} the body and the signature of the webhook */
    public function customerPays(string $id, string $card, int $now): array
    {
        $type = $card === 'test-card-ok' ? 'payment.succeeded' : 'payment.failed';
        $body = json_encode(['id' => "evt_$id", 'type' => $type, 'data' => ['payment' => $id, ...$this->payments[$id]]]);

        return [$body, $this->signature->header($body, $now)];
    }
}

function webhook(PDO $pdo, Signature $signature, string $body, string $header, int $now): int
{
    try {
        $signature->verify($body, $header, $now);
    } catch (BadSignature) {
        return 400;
    }
    new Inbox($pdo)->handle($body, function (array $event) use ($pdo): void {
        $new = ['payment.succeeded' => 'paid', 'payment.failed' => 'payment failed'][$event['type']] ?? null;
        if ($new !== null) {
            $pdo->prepare("UPDATE orders SET status = ? WHERE id = ? AND payment = ? AND total = ? AND status = 'waiting'")
                ->execute([$new, $event['data']['order'], $event['data']['payment'], $event['data']['amount']]);
        }
    });

    return 204;
}

$pdo = new PDO('sqlite::memory:');
$pdo->exec('CREATE TABLE inbox (event_id TEXT PRIMARY KEY);
    CREATE TABLE orders (id TEXT PRIMARY KEY, total INTEGER, payment TEXT, status TEXT)');
$signature = new Signature(['sandbox-secret']);
$service = new PaymentSandbox($signature);

foreach (['17' => 'test-card-ok', '18' => 'test-card-empty'] as $order => $card) {
    $payment = $service->create((string) $order, 79900);
    $pdo->prepare("INSERT INTO orders VALUES (?, 79900, ?, 'waiting')")->execute([$order, $payment]);
    [$body, $header] = $service->customerPays($payment, $card, now: 1000);
    echo "Order $order: ", webhook($pdo, $signature, $body, $header, now: 1001);
    echo ', status ', $pdo->query("SELECT status FROM orders WHERE id = '$order'")->fetchColumn(), "\n";
}
echo 'A forgery: ', webhook($pdo, $signature, '{"id": "evt_x", "type": "payment.succeeded"}', 't=1000,v1=' . str_repeat('0', 64), 1001), "\n";
