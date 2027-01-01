<?php

declare(strict_types=1);

use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface;
use Psr\Http\Message\ServerRequestInterface;
use Psr\Http\Server\MiddlewareInterface;
use Psr\Http\Server\RequestHandlerInterface;

/** Runs the request through a list of middleware, and finally through the router. */
final readonly class Pipeline implements RequestHandlerInterface
{
    /** @param list<MiddlewareInterface> $stations */
    public function __construct(private array $stations, private RequestHandlerInterface $last) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        if ($this->stations === []) {
            return $this->last->handle($request);
        }
        [$first, $rest] = [$this->stations[0], array_slice($this->stations, 1)];

        return $first->process($request, new self($rest, $this->last));
    }
}

/** Calls the handler that belongs to the path. */
final readonly class RouterHandler implements RequestHandlerInterface
{
    public function __construct(private Router $router, private ResponseFactoryInterface $responses) {}

    public function handle(ServerRequestInterface $request): ResponseInterface
    {
        [$handler, $parameters] = $this->router->match($request->getMethod(), $request->getUri()->getPath());
        $response = $this->responses->createResponse()->withHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->getBody()->write($handler(...$parameters));

        return $response;
    }
}

final readonly class SecurityHeaders implements MiddlewareInterface
{
    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        return $handler->handle($request)
            ->withHeader('X-Content-Type-Options', 'nosniff')
            ->withHeader('Referrer-Policy', 'same-origin');
    }
}

/** Turns exceptions into proper answers. */
final readonly class ErrorHandler implements MiddlewareInterface
{
    public function __construct(private ResponseFactoryInterface $responses, private Closure $log) {}

    public function process(ServerRequestInterface $request, RequestHandlerInterface $handler): ResponseInterface
    {
        try {
            return $handler->handle($request);
        } catch (NotFound $problem) {
            return $this->answer(404, 'This page doesn\'t exist.');
        } catch (WrongMethod $problem) {
            return $this->answer(405, $problem->getMessage())
                ->withHeader('Allow', implode(', ', $problem->allowed));
        } catch (Throwable $problem) {
            $id = bin2hex(random_bytes(4));
            ($this->log)("[$id] " . $problem::class . ': ' . $problem->getMessage());

            return $this->answer(500, "Something went wrong on our side. Please mention the number $id.");
        }
    }

    private function answer(int $status, string $text): ResponseInterface
    {
        $response = $this->responses->createResponse($status)
            ->withHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->getBody()->write($text);

        return $response;
    }
}
