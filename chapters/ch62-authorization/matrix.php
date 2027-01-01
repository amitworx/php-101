<?php

declare(strict_types=1);

function may(string $role, string $action): bool
{
    return match ($role) {
        'admin' => true,
        'editor' => in_array($action, ['read', 'write', 'publish'], true),
        'author' => in_array($action, ['read', 'write'], true),
        'visitor' => $action === 'read',
        default => false,
    };
}

$expected = <<<'TABLE'
    role     read  write  publish  delete
    visitor  yes   no     no       no
    author   yes   yes    no       no
    editor   yes   yes    yes      no
    admin    yes   yes    yes      yes
    robot    no    no     no       no
    TABLE;

$rows = array_map(fn (string $line): array => preg_split('/ +/', $line), explode("\n", $expected));
$actions = array_slice(array_shift($rows), 1);
$wrong = 0;
foreach ($rows as [$role, , , ,]) {
    foreach ($actions as $i => $action) {
        $should = array_find($rows, fn (array $row): bool => $row[0] === $role)[$i + 1] === 'yes';
        if (may($role, $action) !== $should) {
            echo "Wrong: $role, $action\n";
            $wrong++;
        }
    }
}
echo count($rows) * count($actions), " cases checked, $wrong wrong\n";
