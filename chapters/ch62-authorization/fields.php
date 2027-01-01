<?php

declare(strict_types=1);

/**
 * @param array<string, mixed> $input
 * @return array<string, mixed>
 */
function allowedFields(array $input, bool $isAdmin): array
{
    $fields = $isAdmin ? ['name', 'city', 'role', 'credit_limit'] : ['name', 'city'];

    return array_intersect_key($input, array_flip($fields));
}

$sent = ['name' => 'Asha', 'role' => 'admin', 'credit_limit' => 1_000_000];
echo json_encode(allowedFields($sent, isAdmin: false)), "\n";
echo json_encode(allowedFields($sent, isAdmin: true)), "\n";
