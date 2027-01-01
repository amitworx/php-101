<?php

declare(strict_types=1);

// 1. The pull request shows a red cross and a link to the log.
// 2. With every push: a), b), d). Nightly: c), and d) once more, since new holes become known every day.
//    e) depends on the time. If they take five minutes, run them for pull requests.

// 3. The test for the edge: exactly 5000.
$shipping = fn (int $total): int => $total >= 5000 ? 0 : 400;
$mutant = fn (int $total): int => $total > 5000 ? 0 : 400;
assert($shipping(5000) === 0 && $mutant(5000) !== 0);

// 4. The numbers are attributes of project/metrics.
function checkCoverage(string $cloverXml, float $minimum): bool
{
    $metrics = new SimpleXMLElement($cloverXml)->project->metrics;
    $all = (int) $metrics['statements'];

    return $all === 0 || (int) $metrics['coveredstatements'] / $all * 100 >= $minimum;
}
$xml = '<coverage><project><metrics statements="200" coveredstatements="150"/></project></coverage>';
assert(checkCoverage($xml, 75.0) && !checkCoverage($xml, 75.1));

echo "All checks passed.\n";
