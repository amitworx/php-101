<?php

declare(strict_types=1);

echo json_encode(['tags' => [], 'settings' => []]), "\n";
echo json_encode(['tags' => [], 'settings' => (object) []]), "\n";
echo json_encode(['ids' => array_filter([1, null, 3])]), "\n";
echo json_encode(['ids' => array_values(array_filter([1, null, 3]))]), "\n";
