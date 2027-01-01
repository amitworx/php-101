<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');

echo $site->get('/account.php')->body;
$before = $site->cookies['shop'];

$site->post('/login.php', ['user' => 'asha', 'password' => 'test-only-password']);
var_dump($site->cookies['shop'] !== $before);
echo $site->get('/account.php')->body;

echo 'After 40 minutes: ', $site->get('/account.php', ['X-Test-Minutes' => '40'])->body;

$site->post('/login.php', ['user' => 'asha', 'password' => 'test-only-password']);
echo $site->get('/logout.php')->body, $site->get('/account.php')->body;
