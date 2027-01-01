<?php

function double(int $number): int
{
    return $number * 2;
}

var_dump(double('21'));
var_dump(double(true));
var_dump(double(3.0));
