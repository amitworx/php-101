<?php

declare(strict_types=1);

$height = 152;
$withParent = true;
$isPregnant = false;

$tallEnough = $height >= 140;
$mayRide = ($tallEnough || $withParent) && !$isPregnant;

var_dump($mayRide);
