<?php

// 1. The number of hours in a year that isn't a leap year.
assert(365 * 24 === 8760);

// 2. Add this to the page: <p>Today is <?php echo date('j F Y'); ?\>.</p>
assert(date('j F Y', 0) === '1 January 1970');

// 3. PHP says "Parse error: syntax error, unexpected token ..." and a line
//    number. The line is often the one AFTER the missing semicolon, because
//    that's where PHP notices that something is wrong.

// 4. Two lines are enough.
$text = PHP_VERSION . "\n" . ini_get('memory_limit') . "\n";
assert(substr_count($text, "\n") === 2);

echo "All checks passed.\n";
