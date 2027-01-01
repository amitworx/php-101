<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

echo new Site(__DIR__ . '/site')->get('/psr.php?x=1');
