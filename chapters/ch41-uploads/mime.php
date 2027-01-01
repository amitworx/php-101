<?php

declare(strict_types=1);

$tinyPng = base64_decode(
    'iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAYAAAAfFcSJAAAADUlEQVR42mNkYPhfDwAChwGA60e6kgAAAABJRU5ErkJggg==',
);

$files = [
    'dot.png' => $tinyPng,
    'holiday.jpg' => 'This is not a photo.',
    'invoice.pdf' => "%PDF-1.7\n",
    'cute-cat.png' => "<?php echo 'gotcha';",
];

$detective = new finfo(FILEINFO_MIME_TYPE);
foreach ($files as $name => $content) {
    echo str_pad($name, 14), $detective->buffer($content), "\n";
}
