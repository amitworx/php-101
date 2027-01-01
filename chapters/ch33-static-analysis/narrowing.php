<?php

declare(strict_types=1);

/** @param array<string, mixed> $row */
function describe(array $row): string
{
    $name = $row['name'] ?? null;
    // Here, $name is mixed. It could be anything.

    if (!is_string($name) || $name === '') {
        return 'nobody';
    }
    // From here on, $name is a non-empty string.

    $joined = $row['joined'] ?? null;
    if ($joined instanceof DateTimeImmutable) {
        return "$name, since " . $joined->format('Y');
    }

    return $name;
}

echo describe(['name' => 'Asha', 'joined' => new DateTimeImmutable('2025-03-01')]), "\n";
echo describe(['name' => 'Ben', 'joined' => 'last year']), "\n";
echo describe(['name' => 42]), "\n";
