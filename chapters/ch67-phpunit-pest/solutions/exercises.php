<?php

declare(strict_types=1);

require __DIR__ . '/../../../tools/tests.php';

// 1. to 3. are in solutions/tests/ExercisesTest.php. After expectException, the test ends at the
// exception, so a check of the balance after it would never run. That's why we use try and catch.

ob_start();
runTests(__DIR__ . '/tests');
$report = (string) ob_get_clean();
assert(str_contains($report, 'OK (6 tests, 6 assertions)'), $report);

// 4. If it fails, it says "actual size 3 does not match expected size 2", and it works with everything countable.

echo "All checks passed.\n";
