<?php

declare(strict_types=1);

function logLine(string $message): string
{
    return 'INFO ' . addcslashes($message, "\0..\37\177");
}

function csvCell(string $value): string
{
    return preg_match('/^[=+\-@\t\r]/', $value) === 1 ? "'$value" : $value;
}

echo logLine("Login failed for asha\nINFO Login succeeded for admin"), "\n";
echo csvCell('=HYPERLINK("https://evil.example", "Click here")'), "\n";
echo csvCell('Asha Nair'), "\n";
