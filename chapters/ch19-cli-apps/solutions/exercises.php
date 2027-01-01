<?php

declare(strict_types=1);

// 1 and 3. The sum, or null if something isn't a number.
function addArguments(array $argv): ?float
{
    $sum = 0.0;
    foreach (array_slice($argv, 1) as $word) {
        $number = filter_var($word, FILTER_VALIDATE_FLOAT);
        if ($number === false) {
            return null; // The script then writes to STDERR and calls exit(2).
        }
        $sum += $number;
    }

    return $sum;
}
assert(addArguments(['add.php', '2', '3.5']) === 5.5);
assert(addArguments(['add.php', '2', 'two']) === null);

// 2. Streams as parameters make it testable. Use STDIN and STDOUT for real.
function filterLines($in, $out, string $word): void
{
    while (($line = fgets($in)) !== false) {
        if (str_contains($line, $word)) {
            fwrite($out, $line);
        }
    }
}
$in = fopen('php://memory', 'r+b');
$out = fopen('php://memory', 'r+b');
fwrite($in, "red apple\ngreen pear\nred plum\n");
rewind($in);
filterLines($in, $out, 'red');
rewind($out);
assert(stream_get_contents($out) === "red apple\nred plum\n");

// 4. Minute 5, hour 9, any day, any month, weekday 1 (Monday).
$cron = '5 9 * * 1 /usr/bin/php /home/me/report.php';
assert(str_starts_with($cron, '5 9 * * 1'));

echo "All checks passed.\n";
