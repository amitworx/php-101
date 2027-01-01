<?php

declare(strict_types=1);

require __DIR__ . '/../../tools/Site.php';

@mkdir(__DIR__ . '/out_photos');
$site = new Site(__DIR__ . '/site');
$png = base64_decode(
    'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==',
);

$tries = [
    ['dot.png', $png, 'image/png'],
    ['../../evil.php', $png, 'image/png'],
    ['cat.png', '<?php echo "gotcha";', 'image/png'],
    ['big.png', $png . str_repeat('x', 2_000_001), 'image/png'],
];
foreach ($tries as [$name, $content, $type]) {
    $answer = $site->upload('/upload.php', 'photo', $name, $content, $type);
    echo str_pad($name, 15), $answer->status, ' ', preg_replace('/[a-f0-9]{32}/', '(random)', $answer->body), "\n";
    $last = $answer->status === 201 ? $answer->body : $last;
}

$photo = $site->get($last);
echo "\n", $photo->header('Content-Type'), ', ', strlen($photo->body), " bytes\n";
echo $site->get('/photo.php?name=../site/photo.php')->status, "\n";

array_map(unlink(...), glob(__DIR__ . '/out_photos/*'));
rmdir(__DIR__ . '/out_photos');
