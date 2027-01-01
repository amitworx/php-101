<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');

echo $site->get('/theme.php')->body;
$answer = $site->get('/theme.php?set=dark');
echo preg_replace('/expires=[^;]+/', 'expires=(in a year)', $answer->header('Set-Cookie')), "\n";
echo $site->get('/theme.php')->body;
