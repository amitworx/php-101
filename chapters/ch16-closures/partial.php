<?php

// Needs PHP 8.6
declare(strict_types=1);

$dashes = str_replace(' ', '-', ?);
$isPublished = in_array(?, ['live', 'archived'], strict: true);

echo $dashes('ten easy breakfasts'), "\n";
var_dump($isPublished('live'), $isPublished('draft'));
