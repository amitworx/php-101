<?php

declare(strict_types=1);

$memory = fopen('php://memory', 'r+b');
fwrite($memory, "first\nsecond\n");
rewind($memory);
echo fgets($memory);

$file = __DIR__ . '/out_story.txt.gz';
file_put_contents("compress.zlib://$file", str_repeat('Once upon a time. ', 500));
echo filesize($file) < 200 ? 'Small on disk, ' : 'Big on disk, ';
echo strlen(file_get_contents("compress.zlib://$file")), " bytes when unpacked\n";
unlink($file);
