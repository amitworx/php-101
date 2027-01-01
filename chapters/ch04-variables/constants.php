<?php

// Output varies a little with the PHP version.
const SEATS = 120;
const TAX_RATE = 0.18;
define('SHOP_NAME', 'Tara Books');

$sold = 75;
echo SHOP_NAME, ' has ', SEATS - $sold, " seats left\n";
echo 'Tax on 500: ', 500 * TAX_RATE, "\n";

const SEATS = 200;
