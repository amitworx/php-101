<?php

declare(strict_types=1);

namespace Cms;

final readonly class Request
{
    /**
     * @param array<string, mixed> $form
     * @param array<string, mixed> $files
     */
    public function __construct(public string $method, public string $path, public array $form, public array $files) {}

    public static function fromGlobals(): self
    {
        return new self($_SERVER['REQUEST_METHOD'], rawurldecode((string) parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH)), $_POST, $_FILES);
    }

    public function text(string $name): string
    {
        $value = $this->form[$name] ?? '';

        return is_string($value) ? trim($value) : '';
    }
}

final readonly class Response
{
    /** @param array<string, string> $headers */
    public function __construct(public string $body = '', public int $status = 200, public array $headers = []) {}

    public static function redirect(string $to): self
    {
        return new self('', 303, ['Location' => $to]);
    }

    public function send(): void
    {
        http_response_code($this->status);
        foreach ($this->headers + [
            'Content-Type' => 'text/html; charset=utf-8',
            'Content-Security-Policy' => "default-src 'self'; frame-ancestors 'none'; form-action 'self'; base-uri 'none'",
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
        ] as $name => $value) {
            header("$name: $value");
        }
        echo $this->body;
    }
}

/** Ends the request with an error page. */
final class HttpError extends \RuntimeException
{
    public function __construct(public readonly int $status, string $message)
    {
        parent::__construct($message);
    }
}
