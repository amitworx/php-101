<?php

declare(strict_types=1);

$shout = function (string $text): string {
    return mb_strtoupper($text) . '!';
};

echo $shout('good morning'), "\n";
echo get_debug_type($shout), "\n";

$tools = [
    'shout' => $shout,
    'whisper' => function (string $text): string {
        return mb_strtolower($text) . '...';
    },
];
echo $tools['whisper']('GOOD NIGHT'), "\n";
