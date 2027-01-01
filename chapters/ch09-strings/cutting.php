<?php

declare(strict_types=1);

$name = 'ÉLODIE';
echo strtolower($name), ' or ', mb_strtolower($name), "\n";

$greeting = 'नमस्ते दुनिया';
echo grapheme_substr($greeting, 0, 3), "\n";
echo mb_strimwidth('A very long product title', 0, 15, '…'), "\n";

$first = "caf\u{E9}";
$second = "cafe\u{301}";
var_dump($first === $second);
var_dump(Normalizer::normalize($first) === Normalizer::normalize($second));
