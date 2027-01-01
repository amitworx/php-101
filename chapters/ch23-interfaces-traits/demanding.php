<?php

declare(strict_types=1);

trait HasSlug
{
    abstract protected function slugSource(): string;

    public function slug(): string
    {
        return trim(preg_replace('/[^\p{L}\p{N}]+/u', '-', mb_strtolower($this->slugSource())), '-');
    }
}

final class Recipe
{
    use HasSlug;

    public function __construct(private readonly string $name) {}

    protected function slugSource(): string
    {
        return $this->name;
    }
}

echo new Recipe('Lemon Rice (quick!)')->slug(), "\n";
