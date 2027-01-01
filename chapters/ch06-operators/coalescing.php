<?php

declare(strict_types=1);

$settings = ['colour' => 'green', 'size' => null];

echo $settings['language'] ?? 'English', "\n";
echo $settings['colour'] ?? 'blue', "\n";
echo $settings['size'] ?? 'medium', "\n";

$settings['language'] ??= 'Hindi';
echo $settings['language'], "\n";
