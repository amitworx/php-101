<?php

declare(strict_types=1);

for ($i = 1; $i <= 5; $i++) {
    echo "$i x 7 = ", $i * 7, "\n";
}

for ($row = 1; $row <= 3; $row++) {
    echo str_repeat('*', $row), "\n";
}
