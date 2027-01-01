<?php

declare(strict_types=1);

$texts = ['Order AB-1234 is ready', 'No order here', 'Ref: XY-77'];

foreach ($texts as $text) {
    $found = preg_match('/[A-Z]{2}-\d+/', $text) === 1;
    echo $text, ': ', $found ? 'yes' : 'no', "\n";
}
