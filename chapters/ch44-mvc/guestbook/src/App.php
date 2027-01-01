<?php

declare(strict_types=1);

namespace GuestBook;

use DateTimeImmutable;
use Nyholm\Psr7\Factory\Psr17Factory;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;
use Throwable;

final readonly class App
{
    private GuestBookController $controller;
    private Psr17Factory $responses;

    /** @param array{title: string, file: string, debug: bool} $config */
    public function __construct(private array $config)
    {
        $entries = new JsonEntries($config['file']);
        $this->responses = new Psr17Factory();
        $this->controller = new GuestBookController(
            $entries,
            new SignGuestBook($entries, fn (): DateTimeImmutable => new DateTimeImmutable()),
            new View(__DIR__ . '/../templates'),
            $this->responses,
            $config['title'],
        );
    }

    public function handle(Request $request): Response
    {
        try {
            return match ($request->getMethod() . ' ' . $request->getUri()->getPath()) {
                'GET /' => $this->controller->show($request),
                'POST /' => $this->controller->sign($request),
                default => $this->text(404, 'This page doesn\'t exist.'),
            };
        } catch (Throwable $problem) {
            error_log((string) $problem);

            return $this->text(500, $this->config['debug'] ? (string) $problem : 'Something went wrong.');
        }
    }

    private function text(int $status, string $text): Response
    {
        $response = $this->responses->createResponse($status)
            ->withHeader('Content-Type', 'text/plain; charset=UTF-8');
        $response->getBody()->write($text);

        return $response;
    }
}
