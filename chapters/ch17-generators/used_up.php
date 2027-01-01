<?php

declare(strict_types=1);

function letters(): Generator
{
    yield 'a';
    yield 'b';
}

$letters = letters();
echo implode(',', iterator_to_array($letters)), "\n";

try {
    foreach ($letters as $letter) {
        echo $letter;
    }
} catch (Exception $problem) {
    echo $problem->getMessage(), "\n";
}
