<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');
$site->cookies = ['theme' => 'dark'];

echo $site->get('/inspect.php?page=2&tags[]=red&tags[]=new')->body, "\n";
echo $site->post('/inspect.php?page=2', ['name' => 'Asha', 'age' => '31'], [
    'User-Agent' => 'BookBrowser/1.0',
])->body;
