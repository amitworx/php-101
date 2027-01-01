<?php

declare(strict_types=1);

return [
    'title' => getenv('GUESTBOOK_TITLE') ?: 'Our guest book',
    'file' => getenv('GUESTBOOK_FILE') ?: __DIR__ . '/var/entries.jsonl',
    'debug' => getenv('GUESTBOOK_DEBUG') === '1',
];
