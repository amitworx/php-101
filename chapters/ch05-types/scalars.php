<?php

$guests = 12;            // int: a whole number
$price = 49.50;          // float: a number with a decimal point
$dish = 'biryani';       // string: text
$isVegetarian = false;   // bool: true or false

echo get_debug_type($guests), "\n";
echo get_debug_type($price), "\n";
echo get_debug_type($dish), "\n";
echo get_debug_type($isVegetarian), "\n";
