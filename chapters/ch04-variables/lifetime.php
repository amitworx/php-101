<?php

function forgetful(): int
{
    $count = 0;
    $count++;

    return $count;
}

function remembers(): int
{
    static $count = 0;
    $count++;

    return $count;
}

echo forgetful(), forgetful(), forgetful(), "\n";
echo remembers(), remembers(), remembers(), "\n";
