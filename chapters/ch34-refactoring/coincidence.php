<?php

declare(strict_types=1);

function isValidAge(int $age): bool { return $age >= 18 && $age <= 120; }

function isValidTableWidth(int $cm): bool { return $cm >= 18 && $cm <= 120; }

var_dump(isValidAge(17), isValidTableWidth(100));
