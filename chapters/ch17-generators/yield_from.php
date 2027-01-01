<?php

declare(strict_types=1);

function breakfast(): Generator
{
    yield '08:00' => 'tea';
    yield '08:10' => 'toast';
}

function day(): Generator
{
    yield from breakfast();
    yield '13:00' => 'rice and dal';
    yield from ['17:00' => 'biscuits', '20:00' => 'soup'];
}

foreach (day() as $time => $meal) {
    echo "$time $meal\n";
}
