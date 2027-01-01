<?php

declare(strict_types=1);

final readonly class Page
{
    public string $nonce;

    public function __construct()
    {
        $this->nonce = base64_encode(random_bytes(18));
    }

    /** @return array<string, string> */
    public function headers(): array
    {
        return [
            'Content-Security-Policy' => implode('; ', [
                "default-src 'self'",
                "script-src 'nonce-$this->nonce' 'strict-dynamic'",
                "object-src 'none'",
                "base-uri 'none'",
                "form-action 'self'",
                "frame-ancestors 'none'",
            ]),
            'X-Content-Type-Options' => 'nosniff',
            'Referrer-Policy' => 'strict-origin-when-cross-origin',
            'Permissions-Policy' => 'camera=(), microphone=(), geolocation=()',
            'Strict-Transport-Security' => 'max-age=31536000',
        ];
    }

    public function html(string $comment): string
    {
        return "<script nonce=\"$this->nonce\">startShop();</script>\n<p>$comment</p>\n";
    }
}

$page = new Page();
$show = fn (string $text): string => str_replace($page->nonce, 'R4nd0m', $text);
foreach ($page->headers() as $name => $value) {
    echo $show("$name: $value"), "\n";
}
echo "\n", $show($page->html('<script>steal();</script>'));
