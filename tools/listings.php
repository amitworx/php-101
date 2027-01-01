<?php

declare(strict_types=1);

/*
 * Run the book's listings.
 *
 *   php tools/listings.php check [part-of-a-path]   compare every output with its .out file
 *   php tools/listings.php write [part-of-a-path]   save the current output in the .out files
 */

use Book\Tools\ListingRunner;

require __DIR__ . '/ListingRunner.php';

$mode = $argv[1] ?? 'check';
$paths = [];
foreach (ListingRunner::all($argv[2] ?? '') as $path) {
    $why = ListingRunner::skipReason($path);
    $why === null ? $paths[] = $path : print "SKIP $path ($why)\n";
}

$bad = 0;
foreach (ListingRunner::run($paths) as $path => ['output' => $output, 'exit' => $exit]) {
    $golden = ListingRunner::ROOT . '/chapters/' . substr($path, 0, -4) . '.out';
    if (str_contains($path, '/solutions/')) {
        $ok = $exit === 0 && str_ends_with($output, "All checks passed.\n");
    } elseif ($mode === 'write') {
        file_put_contents($golden, $output);
        $ok = $exit === 0;
    } else {
        $ok = ListingRunner::varies($path) ? $exit === 0 : $output === file_get_contents($golden);
    }
    if (!$ok) {
        $bad++;
        echo "FAIL $path (exit $exit)\n$output\n";
    }
}
echo count($paths), ' listings run, ', $bad, " with problems\n";
exit($mode === 'check' && $bad > 0 ? 1 : 0);
