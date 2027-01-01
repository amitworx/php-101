<?php

declare(strict_types=1);

namespace GuestBook;

use Psr\Http\Message\ResponseFactoryInterface;
use Psr\Http\Message\ResponseInterface as Response;
use Psr\Http\Message\ServerRequestInterface as Request;

final readonly class GuestBookController
{
    public function __construct(
        private Entries $entries,
        private SignGuestBook $sign,
        private View $view,
        private ResponseFactoryInterface $responses,
        private string $title,
    ) {}

    public function show(Request $request): Response
    {
        return $this->page($request, 200);
    }

    public function sign(Request $request): Response
    {
        $fields = (array) $request->getParsedBody();
        $text = fn (string $name): string => is_string($fields[$name] ?? null) ? $fields[$name] : '';

        if (!hash_equals($request->getAttribute('token'), $text('token'))) {
            return $this->responses->createResponse(403);
        }

        $errors = ($this->sign)($text('name'), $text('text'));
        if ($errors !== []) {
            return $this->page($request, 422, $errors, ['name' => $text('name'), 'text' => $text('text')]);
        }

        return $this->responses->createResponse(303)->withHeader('Location', '/');
    }

    /**
     * @param array<string, string> $errors
     * @param array{name: string, text: string} $typed
     */
    private function page(
        Request $request,
        int $status,
        array $errors = [],
        array $typed = ['name' => '', 'text' => ''],
    ): Response {
        $response = $this->responses->createResponse($status)
            ->withHeader('Content-Type', 'text/html; charset=UTF-8');
        $response->getBody()->write($this->view->page('book', [
            'title' => $this->title,
            'entries' => $this->entries->latest(20),
            'errors' => $errors,
            'typed' => $typed,
            'token' => $request->getAttribute('token'),
        ]));

        return $response;
    }
}
