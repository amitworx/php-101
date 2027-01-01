<?php

// Output varies a little with the PHP version.
declare(strict_types=1);

final class Money
{
    public function __construct(public readonly int $paise) {}
}

class FunnyMoney extends Money {}
