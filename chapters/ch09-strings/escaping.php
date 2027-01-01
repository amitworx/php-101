<?php

declare(strict_types=1);

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$comment = '<script>alert("Gotcha")</script> Nice shop!';

echo '<p>', $comment, "</p>\n";
echo '<p>', e($comment), "</p>\n";
