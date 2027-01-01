<?php

declare(strict_types=1);

header('Content-Type: application/json');

try {
    $data = json_decode((string) file_get_contents('php://input'), true, flags: JSON_THROW_ON_ERROR);
} catch (JsonException) {
    http_response_code(400);
    exit(json_encode(['error' => 'This isn\'t valid JSON.']));
}

echo json_encode(['received' => $data, 'post' => $_POST]);
