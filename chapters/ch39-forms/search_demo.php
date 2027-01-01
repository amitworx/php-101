<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');
echo $site->get('/search.php?q=river')->body, "\n";
echo strstr($site->get('/search.php?q=' . urlencode('"><script>alert(1)</script>'))->body, '<p>');
