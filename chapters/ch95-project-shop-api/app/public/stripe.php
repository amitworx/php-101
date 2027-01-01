<?php

declare(strict_types=1);

// The shop with Stripe's test mode, for your own computer only.

require __DIR__ . '/../src/Stripe.php';

use GuzzleHttp\Client;
use Nyholm\Psr7\Factory\Psr17Factory;
use Nyholm\Psr7Server\ServerRequestCreator;
use Psr\Http\Message\{ResponseInterface as Response, ServerRequestInterface as Request};
use Shop\{Orders, Problem, StripePayments, StripeWebhook, WebhookSignature};
use Slim\ResponseEmitter;

$setting = fn (string $name): string => getenv($name) ?: throw new RuntimeException("Please set $name.");

$file = __DIR__ . '/../var/stripe.sqlite';
$isNew = !is_file($file);
is_dir(dirname($file)) || mkdir(dirname($file));
$pdo = new PDO("sqlite:$file");
if ($isNew) {
    $pdo->exec((string) file_get_contents(__DIR__ . '/../schema.sql'));
    $pdo->exec('CREATE TABLE shop (name TEXT NOT NULL)');
    $pdo->prepare('INSERT INTO shop VALUES (?)')->execute(['shop-' . bin2hex(random_bytes(4))]);
    $pdo->exec("INSERT INTO products VALUES ('chair', 'Chair', 249900, 5), ('lamp', 'Desk lamp', 79900, 3)");
    $pdo->prepare('INSERT INTO customers VALUES (1, ?, ?)')->execute(['Asha', hash('sha256', 'token-of-asha')]);
}
$shop = $pdo->query('SELECT name FROM shop')->fetchColumn();

$payments = new StripePayments(new Client(['timeout' => 10, 'connect_timeout' => 3]),
    $setting('STRIPE_TEST_KEY'), $shop, 'http://localhost:8095');
$webhook = new StripeWebhook($setting('STRIPE_WEBHOOK_SECRET'));
$orders = new Orders($pdo);

// Our own webhook address isn't used here, so nobody gets to know its secret
$api = Shop\makeApi($pdo, $payments, new WebhookSignature(random_bytes(32)), time(...));
$api->post('/webhooks/stripe', function (Request $request, Response $response) use ($webhook, $orders): Response {
    $body = (string) $request->getBody();
    if (!$webhook->isGenuine($body, $request->getHeaderLine('Stripe-Signature'), time())) {
        throw new Problem(400, 'The signature is wrong.');
    }
    $news = $webhook->read($body);
    $response->getBody()->write($news === null ? 'ignored'
        : $orders->paymentReported($news['event'], $news['payment'], $news['succeeded'], $news['amount']));

    return $response;
});
$api->get('/thank-you', function (Request $request, Response $response): Response {
    $response->getBody()->write('Thank you! We are waiting for the payment to be confirmed.');

    return $response;
});

$factory = new Psr17Factory();
$request = (new ServerRequestCreator($factory, $factory, $factory, $factory))->fromGlobals();
(new ResponseEmitter())->emit($api->handle($request));
