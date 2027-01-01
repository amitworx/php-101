<?php

declare(strict_types=1);

namespace Cms;

final readonly class View
{
    /** @param array<string, mixed> $shared available in every template */
    public function __construct(private string $folder, private array $shared) {}

    /** @param array<string, mixed> $data */
    public function page(string $template, array $data = [], int $status = 200): Response
    {
        $content = $this->render($template, $data);

        return new Response($this->render('layout', ['content' => $content, 'title' => $data['title'] ?? 'Club news']), $status);
    }

    /** @param array<string, mixed> $data */
    private function render(string $template, array $data): string
    {
        $e = fn (mixed $value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE);
        extract($this->shared + $data, EXTR_SKIP);
        ob_start();
        try {
            require "$this->folder/$template.php";

            return (string) ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }
}
