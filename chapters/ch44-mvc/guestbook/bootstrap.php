<?php

declare(strict_types=1);

// Loads the packages, and our own classes from src/ (PSR-4, prefix GuestBook\).
require __DIR__ . '/../../../vendor/autoload.php';

spl_autoload_register(function (string $class): void {
    $file = __DIR__ . '/src/' . str_replace(['GuestBook\\', '\\'], ['', '/'], $class) . '.php';
    if (str_starts_with($class, 'GuestBook\\') && is_file($file)) {
        require $file;
    }
});

function e(string|int|null $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}
