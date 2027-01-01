<?php

declare(strict_types=1);

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$comment = '<img src=x onerror="alert(1)"> Nice lamp!';
echo '<p>', $comment, "</p>  <- dangerous\n";
echo '<p>', e($comment), "</p>\n";
