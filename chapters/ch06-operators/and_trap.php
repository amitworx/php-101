<?php

declare(strict_types=1);

$isMember = true;
$hasPaid = false;

$welcome = $isMember and $hasPaid;
var_dump($welcome);

$welcome = $isMember && $hasPaid;
var_dump($welcome);
