<?php

// Output varies a little with the PHP version.
declare(strict_types=1);

interface Animal {}
final class Cat implements Animal {}

interface Feeder
{
    public function feed(Animal $animal): void;
}

final class PickyFeeder implements Feeder
{
    public function feed(Cat $cat): void {}
}
