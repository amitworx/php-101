<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

$file = __DIR__ . '/out_entries.jsonl';
putenv("GUESTBOOK_FILE=$file");
putenv('GUESTBOOK_TITLE=The mountain hut');

$site = new Site(__DIR__ . '/guestbook/public', __DIR__ . '/guestbook/public/index.php');

$page = $site->get('/')->body;
preg_match('/name="token" value="(\w+)"/', $page, $found);
$token = $found[1];

echo 'Without a token: ', $site->post('/', ['name' => 'Eve', 'text' => 'Spam'])->status, "\n";
echo 'Without a text:  ', $site->post('/', ['token' => $token, 'name' => 'Asha', 'text' => ' '])->status, "\n";
echo 'All fine:        ', $site->post('/', [
    'token' => $token, 'name' => 'Asha', 'text' => "Lovely view!\nThe <soup> is great, too.",
])->status, "\n\n";

$page = strstr($site->get('/')->body, '<article>');
echo preg_replace('~<time.*</time>~', '<time>(today)</time>', $page);

unlink($file);
