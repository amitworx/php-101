<?php

declare(strict_types=1);

final class Guest
{
    public function __construct(private readonly string $name)
    {
        echo "$this->name arrives.\n";
    }

    public function __destruct()
    {
        echo "$this->name leaves.\n";
    }
}

$first = new Guest('Asha');
$second = new Guest('Ben');
$alsoSecond = $second;

$first = null;
$second = null;
echo "Somebody still holds Ben's key.\n";
$alsoSecond = null;
echo "The end.\n";
