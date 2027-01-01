<?php

declare(strict_types=1);

$children = 0;

echo 'With ??: ', $children ?? 'not given', "\n";
echo 'With ?:: ', $children ?: 'not given', "\n";
