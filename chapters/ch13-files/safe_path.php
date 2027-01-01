<?php

declare(strict_types=1);

function safePath(string $folder, string $wanted): ?string
{
    $base = realpath($folder);
    $full = realpath("$folder/$wanted");

    if ($base === false || $full === false) {
        return null;
    }

    return str_starts_with($full, $base . DIRECTORY_SEPARATOR) ? $full : null;
}

$folder = __DIR__ . '/out_invoices';
mkdir($folder);
touch("$folder/invoice-7.pdf");

foreach (['invoice-7.pdf', '../safe_path.php', 'missing.pdf'] as $wanted) {
    echo $wanted, ' => ', safePath($folder, $wanted) === null ? 'refused' : 'allowed', "\n";
}

unlink("$folder/invoice-7.pdf");
rmdir($folder);
