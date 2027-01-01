<?php

declare(strict_types=1);

$text = 'She said "yes" and then "no".';

preg_match('/".+"/', $text, $greedy);
preg_match('/".+?"/', $text, $lazy);
preg_match('/"[^"]+"/', $text, $precise);

echo $greedy[0], "\n", $lazy[0], "\n", $precise[0], "\n";
