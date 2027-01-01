<?php

declare(strict_types=1);

/**
 * @param resource $in
 * @param callable(string): bool $isValid
 */
function ask($in, string $question, callable $isValid): string
{
    while (true) {
        echo $question, ' ';
        $line = fgets($in);
        if ($line === false) {
            throw new RuntimeException('No more input.');
        }

        $answer = trim($line);
        if ($isValid($answer)) {
            return $answer;
        }
        echo "\nSorry, that doesn't work.\n";
    }
}

// For a real conversation, use STDIN here.
$in = fopen('php://memory', 'r+b');
fwrite($in, "lots\n3\nyes\n");
rewind($in);

$copies = ask($in, 'How many copies?', ctype_digit(...));
$sure = ask($in, "Print $copies copies, yes or no?", fn (string $a): bool => in_array($a, ['yes', 'no'], true));
echo "\n", $sure === 'yes' ? "Printing $copies copies.\n" : "Cancelled.\n";
