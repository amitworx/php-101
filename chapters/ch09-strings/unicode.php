<?php

declare(strict_types=1);

foreach (['Jose', 'José', 'नमस्ते', '👩‍🍳'] as $word) {
    echo $word, ': strlen ', strlen($word),
        ', mb_strlen ', mb_strlen($word),
        ', grapheme_strlen ', grapheme_strlen($word), "\n";
}
