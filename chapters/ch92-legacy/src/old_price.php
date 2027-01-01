<?php

// Found in an old shop. Please don't write anything like this.
function calc($p, $q, $c = null)
{
    $r = $p * $q;
    if ($q > 9) $r = $r - $r / 10;
    if ($c == 'VIP') { $r = $r * 0.95; }
    if ($r > 500 or $c == 'STAFF')
        $s = 0;
    else
        $s = 49;
    if ($c == 'STAFF') $r = $r / 2;
    return round($r + $s);
}
