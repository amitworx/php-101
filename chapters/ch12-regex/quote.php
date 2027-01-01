<?php

declare(strict_types=1);

$search = 'C++ (basics)';
$text = 'We offer C++ (basics) and PHP.';

echo preg_replace('/' . preg_quote($search, '/') . '/', '[$0]', $text), "\n";
