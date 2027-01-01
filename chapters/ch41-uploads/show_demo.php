<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$site = new Site(__DIR__ . '/site');
echo $site->upload('/show.php', 'photo', 'holiday.jpg', 'This is not a photo.', 'image/jpeg')->body;
