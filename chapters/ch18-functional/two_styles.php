<?php

declare(strict_types=1);

$students = [
    ['name' => 'Ira', 'marks' => [70, 90, 80]],
    ['name' => 'Sam', 'marks' => [40, 50, 45]],
    ['name' => 'Jo', 'marks' => [88, 92, 90]],
];

// Style 1: a loop
$passed = [];
foreach ($students as $student) {
    $average = array_sum($student['marks']) / count($student['marks']);
    if ($average >= 60) {
        $passed[$student['name']] = $average;
    }
}

// Style 2: functional
$average = fn (array $s): float|int => array_sum($s['marks']) / count($s['marks']);
$averages = array_combine(array_column($students, 'name'), array_map($average, $students));
$passedToo = array_filter($averages, fn (float|int $a): bool => $a >= 60);

var_dump($passed === $passedToo);
echo json_encode($passed), "\n";
