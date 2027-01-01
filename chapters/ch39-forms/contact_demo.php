<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');

$answer = $site->post('/contact.php', ['name' => 'Asha "Ash" Nair', 'email' => 'asha@', 'topic' => 'order', 'message' => 'Hi']);
echo "Status $answer->status\n", strstr($answer->body, '<h1>'), "\n";

$fields = ['name' => 'Asha', 'email' => 'asha@example.com', 'topic' => 'order', 'message' => 'Where is my lamp?'];
echo $site->post('/contact.php', $fields);
