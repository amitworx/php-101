<?php

declare(strict_types=1);

$text = '{"city": "Pune", "temp": 31.5, "days": ["hot", "hotter"], "sensor": {"id": 7}}';

$weather = json_decode($text, associative: true, flags: JSON_THROW_ON_ERROR);

echo $weather['city'], ': ', $weather['temp'], "\n";
echo $weather['days'][1], ', sensor ', $weather['sensor']['id'], "\n";
