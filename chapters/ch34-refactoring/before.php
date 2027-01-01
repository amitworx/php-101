<?php

declare(strict_types=1);

function calc(array $d, $t, $f = false)
{
    $r = 0;
    if (count($d) > 0) {
        $w = 0;
        foreach ($d as $x) {
            $w = $w + $x['w'] * $x['q'];
        }
        if ($t == 1) {
            $r = 40;
            if ($w > 500) {
                $r = $r + ceil(($w - 500) / 500) * 20;
            }
        } else {
            $r = 200;
            if ($w > 500) {
                $r = $r + ceil(($w - 500) / 500) * 150;
            }
        }
        if ($f) {
            $r = $r + 60;
        }
    }

    return $r;
}

$parcel = [['w' => 420, 'q' => 1], ['w' => 15, 'q' => 10]];
echo calc($parcel, 1), ' ', calc($parcel, 2), ' ', calc($parcel, 1, true), ' ', calc([], 1), "\n";
