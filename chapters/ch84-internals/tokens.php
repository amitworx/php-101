<?php

declare(strict_types=1);

foreach (PhpToken::tokenize('<?php $sum = 2 + 3;') as $token) {
    if (!$token->isIgnorable()) {
        echo str_pad($token->getTokenName(), 12), $token->text, "\n";
    }
}
