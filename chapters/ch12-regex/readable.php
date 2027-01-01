<?php

declare(strict_types=1);

$pattern = '/\A
    (?<hours>   [01]\d | 2[0-3] )   # 00 to 23
    :
    (?<minutes> [0-5]\d )           # 00 to 59
\z/x';

foreach (['09:30', '23:59', '24:00', '7:15'] as $time) {
    echo $time, ' ', preg_match($pattern, $time) === 1 ? 'ok' : 'wrong', "\n";
}
