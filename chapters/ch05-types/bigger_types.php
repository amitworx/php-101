<?php

$shopping = ['milk', 'rice', 'soap'];      // array: a list of values
$today = new DateTimeImmutable('2027-01-15');   // object: data plus abilities
$middleName = null;                        // null: nothing at all

echo get_debug_type($shopping), "\n";
echo get_debug_type($today), "\n";
echo get_debug_type($middleName), "\n";
echo $today->format('l'), "\n";
