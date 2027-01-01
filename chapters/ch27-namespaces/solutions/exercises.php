<?php

declare(strict_types=1);

// 1. src/Mail/Templates/Welcome.php
// 2. App\Mail\Templates\Welcome. A name without a leading backslash starts where you are.

// 3. Cut off the prefix, turn the backslashes around, and add .php.
function classToPath(string $class, string $prefix, string $folder): ?string
{
    if (!str_starts_with($class, $prefix)) {
        return null;
    }

    return $folder . str_replace('\\', '/', substr($class, strlen($prefix))) . '.php';
}
assert(classToPath('App\Mail\Templates\Welcome', 'App\\', 'src/') === 'src/Mail/Templates/Welcome.php');
assert(classToPath('Other\Thing', 'App\\', 'src/') === null);

// 4. The leading backslash starts at the root, and Throwable lives there.

echo "All checks passed.\n";
