<?php

declare(strict_types=1);

final class Download
{
    public private(set) int $percent = 0;

    public function __construct(public readonly string $file) {}

    public function progress(int $steps): void
    {
        $this->percent = min(100, $this->percent + $steps);
    }
}

$download = new Download('book.epub');
$download->progress(30);
$download->progress(45);
echo "$download->file: $download->percent%\n";

try {
    $download->percent = 100;
} catch (Error $problem) {
    echo $problem->getMessage(), "\n";
}
