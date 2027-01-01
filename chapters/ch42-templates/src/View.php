<?php

declare(strict_types=1);

function e(string|int|float|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

final readonly class View
{
    public function __construct(private string $folder) {}

    /** @param array<string, mixed> $data */
    public function render(string $template, array $data = []): string
    {
        $content = $this->fill($template, $data);

        return isset($data['layout'])
            ? $this->fill($data['layout'], ['content' => $content] + $data)
            : $content;
    }

    /** @param array<string, mixed> $data */
    private function fill(string $__template, array $data): string
    {
        extract($data, EXTR_SKIP);
        ob_start();
        try {
            require "$this->folder/$__template.php";

            return (string) ob_get_contents();
        } finally {
            ob_end_clean();
        }
    }
}
