<?php

declare(strict_types=1);

// Try: php options.php --city=Pune --limit=3 -v
$options = getopt('v', ['city:', 'limit::', 'help']);

if (isset($options['help'])) {
    echo "Options: --city=NAME  --limit=NUMBER  -v (say more)\n";
    exit;
}

$city = $options['city'] ?? 'everywhere';
$limit = (int) ($options['limit'] ?? 10);
$verbose = isset($options['v']);

echo "Showing $limit orders from $city.\n";
echo $verbose ? "I'll tell you every detail.\n" : "I'll keep it short.\n";
