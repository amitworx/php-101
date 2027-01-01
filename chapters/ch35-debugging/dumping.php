<?php

declare(strict_types=1);

function peek(mixed $value, string $label = ''): mixed
{
    $caller = debug_backtrace(DEBUG_BACKTRACE_IGNORE_ARGS, 1)[0];
    fprintf(STDOUT, "[%s:%d] %s%s\n", basename($caller['file']), $caller['line'],
        $label === '' ? '' : "$label = ", var_export($value, true));

    return $value;
}

$prices = [100, 250, 75];
$total = peek(array_sum($prices), 'sum') - peek((int) round(425 * 0.1), 'discount');
echo "$total\n";
