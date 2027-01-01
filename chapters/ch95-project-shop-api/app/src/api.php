<?php

declare(strict_types=1);

namespace Shop;

use Closure;
use PDO;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\App;
use Slim\Exception\HttpException;
use Slim\Factory\AppFactory;

require_once __DIR__ . '/../../../../vendor/autoload.php';
foreach (['Problem', 'Catalogue', 'Payments', 'Orders'] as $file) {
    require_once __DIR__ . "/$file.php";
}

/** @param Closure(): int $clock */
function makeApi(PDO $pdo, PaymentProvider $payments, WebhookSignature $signature, Closure $clock): App
{
    $app = AppFactory::create();
    $catalogue = new Catalogue($pdo);
    $orders = new Orders($pdo);

    $json = function (Response $response, mixed $data, int $status = 200): Response {
        $response->getBody()->write(json_encode($data, JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE));

        return $response->withStatus($status)->withHeader('Content-Type', 'application/json');
    };
    $customer = function (Request $request) use ($pdo): int {
        $query = $pdo->prepare('SELECT id FROM customers WHERE token_hash = ?');
        $query->execute([hash('sha256', substr($request->getHeaderLine('Authorization'), strlen('Bearer ')))]);

        return $query->fetchColumn() ?: throw new Problem(401, 'Please send a valid token.');
    };
    $show = fn (array $order): array => array_intersect_key($order, array_flip(['id', 'status', 'total', 'payment_url']));

    $app->get('/products', function (Request $request, Response $response) use ($catalogue, $json): Response {
        $query = $request->getQueryParams();
        $size = filter_var($query['size'] ?? 20, FILTER_VALIDATE_INT, ['options' => ['min_range' => 1, 'max_range' => 100]]);
        $after = $query['after'] ?? '';
        if ($size === false || !is_string($after)) {
            throw new Problem(422, 'size must be between 1 and 100.');
        }

        return $json($response, $catalogue->page($after, $size));
    });

    $app->post('/orders', function (Request $request, Response $response) use ($orders, $payments, $customer, $clock, $json, $show): Response {
        $customerId = $customer($request);
        $key = $request->getHeaderLine('Idempotency-Key');
        if (preg_match('/^[\w-]{8,64}$/D', $key) !== 1) {
            throw new Problem(400, 'Please send an Idempotency-Key with 8 to 64 characters.');
        }
        $id = $orders->place($customerId, $key, OrderInput::read((string) $request->getBody()), $clock());
        $order = $orders->get($id, $customerId);
        if ($order['payment_id'] === null) {
            $orders->attachPayment($id, $payments->start($id, $order['total'])); // after the transaction, not in it
            $order = $orders->get($id, $customerId);
        }

        return $json($response, $show($order), 201)->withHeader('Location', "/orders/$id");
    });

    $app->get('/orders/{id:\d{1,9}}', fn (Request $request, Response $response, array $args): Response
        => $json($response, $show($orders->get((int) $args['id'], $customer($request)))));

    $app->post('/webhooks/payments', function (Request $request, Response $response) use ($orders, $signature, $clock, $json): Response {
        $body = (string) $request->getBody();
        if (!$signature->isValid($body, $request->getHeaderLine('Signature'), $clock())) {
            throw new Problem(400, 'The signature is wrong.');
        }
        $event = json_decode($body, true, flags: JSON_THROW_ON_ERROR);
        $result = in_array($event['type'], ['payment.succeeded', 'payment.failed'], true)
            ? $orders->paymentReported($event['id'], $event['payment'], $event['type'] === 'payment.succeeded', $event['amount'])
            : 'ignored';

        return $json($response, ['result' => $result]);
    });

    // Every problem gets the same form (RFC 9457)
    $app->addRoutingMiddleware();
    $app->add(function (Request $request, Handler $next) use ($app, $json): Response {
        try {
            return $next->handle($request);
        } catch (Problem $problem) {
            [$status, $detail] = [$problem->status, $problem->getMessage()];
        } catch (HttpException $problem) {
            [$status, $detail] = [$problem->getCode(), $problem->getDescription()];
        } catch (\Throwable $problem) {
            error_log((string) $problem);
            [$status, $detail] = [500, 'Something went wrong on our side.'];
        }

        return $json($app->getResponseFactory()->createResponse(), ['status' => $status, 'detail' => $detail], $status)
            ->withHeader('Content-Type', 'application/problem+json');
    });

    return $app;
}
