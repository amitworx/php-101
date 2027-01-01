<?php

declare(strict_types=1);

use DI\Container;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Psr\Http\Server\RequestHandlerInterface as Handler;
use Slim\App;
use Slim\Exception\HttpNotFoundException;
use Slim\Factory\AppFactory;

require_once __DIR__ . '/Links.php';

function makeApp(PDO $pdo): App
{
    AppFactory::setContainer(new Container([PDO::class => $pdo]));
    $app = AppFactory::create();
    $app->addBodyParsingMiddleware();

    $app->post('/links', function (Request $request, Response $response): Response {
        $code = $this->get(Links::class)->add((string) ($request->getParsedBody()['url'] ?? ''));
        $response->getBody()->write(json_encode(['short' => "/$code"], JSON_THROW_ON_ERROR | JSON_UNESCAPED_SLASHES));

        return $response->withStatus(201)->withHeader('Content-Type', 'application/json');
    });

    $app->get('/{code:[\w-]{7}}', function (Request $request, Response $response, array $args): Response {
        $url = $this->get(Links::class)->follow($args['code']) ?? throw new HttpNotFoundException($request);

        return $response->withStatus(302)->withHeader('Location', $url);
    });

    // Middleware: turns our own exceptions into answers with the status 422.
    $app->add(function (Request $request, Handler $next) use ($app): Response {
        try {
            return $next->handle($request);
        } catch (DomainException $problem) {
            $response = $app->getResponseFactory()->createResponse(422);
            $response->getBody()->write(json_encode(['problem' => $problem->getMessage()], JSON_THROW_ON_ERROR));

            return $response->withHeader('Content-Type', 'application/json');
        }
    });
    $app->addErrorMiddleware(displayErrorDetails: false, logErrors: false, logErrorDetails: false)
        ->getDefaultErrorHandler()->forceContentType('application/json');

    return $app;
}
