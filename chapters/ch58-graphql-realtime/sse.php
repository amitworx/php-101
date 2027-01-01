<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');
echo $site->get('/events.php')->body;
echo "--- after a break, starting from event 2 ---\n";
echo $site->get('/events.php', ['Last-Event-ID' => '2'])->body;
