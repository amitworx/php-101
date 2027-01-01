<?php

$original = 10;
$copy = $original;
$label = &$original;

$original = 99;

echo "Copy: $copy\n";
echo "Label: $label\n";

$label = 1;
echo "Original: $original\n";
