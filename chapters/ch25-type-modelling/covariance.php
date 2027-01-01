<?php

declare(strict_types=1);

interface Animal
{
    public function sound(): string;
}

final class Cat implements Animal
{
    public function sound(): string { return 'Meow'; }
    public function purr(): string { return 'Prrr'; }
}

interface Shelter
{
    public function adopt(): Animal;
}

final class CatShelter implements Shelter
{
    #[\Override]
    public function adopt(): Cat
    {
        return new Cat();
    }
}

echo new CatShelter()->adopt()->purr(), "\n";
