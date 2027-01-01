<?php

declare(strict_types=1);

interface Animal {}
final class Cat implements Animal {}
final class Dog implements Animal {}

interface CatFeeder
{
    public function feed(Cat $cat): string;
}

final class AnimalFeeder implements CatFeeder
{
    #[\Override]
    public function feed(Animal $animal): string
    {
        return 'Fed a ' . strtolower($animal::class);
    }
}

$feeder = new AnimalFeeder();
echo $feeder->feed(new Cat()), ', ', $feeder->feed(new Dog()), "\n";
