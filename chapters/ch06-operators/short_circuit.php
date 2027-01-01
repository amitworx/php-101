<?php

declare(strict_types=1);

$people = 0;
$total = 900;

if ($people > 0 && $total / $people > 100) {
    echo "That's more than 100 each.\n";
} else {
    echo "Nothing to split.\n";
}
