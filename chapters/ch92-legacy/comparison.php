<?php

declare(strict_types=1);

// Until PHP 7.4, the first two were true.
foreach ([[0, 'text'], [0, ''], ['1', '01'], [100, '1e2'], [null, false]] as [$a, $b]) {
    echo str_pad(var_export($a, true) . ' == ' . var_export($b, true), 18), $a == $b ? 'true' : 'false', "\n";
}
