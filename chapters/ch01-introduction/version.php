<?php

// Output varies.
echo 'This is PHP ', PHP_VERSION, "\n";
echo 'It runs on ', PHP_OS_FAMILY, "\n";

if (version_compare(PHP_VERSION, '8.4', '>=')) {
    echo "Great, you can run every chapter of this book.\n";
} else {
    echo "Please update PHP first.\n";
}
