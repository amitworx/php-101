<?php

declare(strict_types=1);

$base = __DIR__ . '/out_shop';
mkdir("$base/photos/2027", 0755, recursive: true);

foreach (['a.jpg', 'b.jpg', 'notes.txt'] as $name) {
    touch("$base/photos/$name");
}
touch("$base/photos/2027/c.jpg");

echo implode(', ', array_map(basename(...), glob("$base/photos/*.jpg"))), "\n";

$all = new RecursiveIteratorIterator(
    new RecursiveDirectoryIterator($base, FilesystemIterator::SKIP_DOTS),
    RecursiveIteratorIterator::CHILD_FIRST,
);

$files = 0;
foreach ($all as $item) {
    $files += $item->isFile() ? 1 : 0;
    $item->isDir() ? rmdir($item->getPathname()) : unlink($item->getPathname());
}
rmdir($base);

echo "$files files found and removed\n";
