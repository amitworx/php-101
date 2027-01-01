<?php

declare(strict_types=1);

/** Stop a spreadsheet from treating text as a formula. */
function plainCell(string $text): string
{
    return preg_match('/\A[=+\-@\t\r]/', $text) === 1 ? "'" . $text : $text;
}

$rows = [
    ['Lamp', 'Warm, soft light'],
    ['Desk', '=HYPERLINK("https://bad.example","Click me")'],
];

$out = fopen('php://output', 'wb');
fputcsv($out, ['name', 'description'], escape: '');
foreach ($rows as $row) {
    fputcsv($out, array_map(plainCell(...), $row), escape: '');
}
fclose($out);
