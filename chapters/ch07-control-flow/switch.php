<?php

declare(strict_types=1);

$size = 'M';

switch ($size) {
    case 'S':
        echo "Small\n";
        break;
    case 'M':
        echo "Medium\n";
    case 'L':
        echo "Large\n";
        break;
    default:
        echo "Unknown size\n";
}
