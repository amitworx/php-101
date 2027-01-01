<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$asha = new Site(__DIR__ . '/site');
$first = $asha->get('/visits.php');
echo preg_replace('/shop=[^;]+/', 'shop=(a random number)', $first->header('Set-Cookie')), "\n";
echo $first->body, $asha->get('/visits.php')->body, $asha->get('/visits.php')->body;

$asha->cookies = [];
echo 'Without the cookie: ', $asha->get('/visits.php')->body;
