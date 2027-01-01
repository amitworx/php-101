<?php

declare(strict_types=1);

namespace GuestBook;

final readonly class View
{
    public function __construct(private string $folder) {}

    /** @param array<string, mixed> $data */
    public function page(string $template, array $data): string
    {
        return $this->fill('layout', ['content' => $this->fill($template, $data)] + $data);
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
