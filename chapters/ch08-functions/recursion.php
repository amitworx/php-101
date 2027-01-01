<?php

declare(strict_types=1);

$comments = [
    ['text' => 'Lovely recipe!', 'replies' => [
        ['text' => 'Agreed.', 'replies' => []],
        ['text' => 'Too spicy for me.', 'replies' => [
            ['text' => 'Try half the chilli.', 'replies' => []],
        ]],
    ]],
];

function show(array $comments, int $depth = 0): void
{
    foreach ($comments as $comment) {
        echo str_repeat('    ', $depth), $comment['text'], "\n";
        show($comment['replies'], $depth + 1);
    }
}

show($comments);
