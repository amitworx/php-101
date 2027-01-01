<?php

declare(strict_types=1);

// 1. __clone runs on the copy and gives it its own list.
final class Playlist
{
    public function __construct(public string $title, public ArrayObject $songs) {}

    public function __clone()
    {
        $this->songs = clone $this->songs;
    }
}
$mix = new Playlist('Monday', new ArrayObject(['Rain']));
$copy = clone $mix;
$copy->songs->append('Sun');
assert(count($mix->songs) === 1 && count($copy->songs) === 2);

// 2. var_dump shows only what this returns.
final class User
{
    public function __construct(public readonly string $name, private readonly string $hash) {}

    /** @return array<string, string> */
    public function __debugInfo(): array
    {
        return ['name' => $this->name, 'hash' => '(hidden)'];
    }
}
ob_start();
var_dump(new User('asha', '$2y$secret'));
assert(!str_contains((string) ob_get_clean(), '$2y$secret'));

// 3. Ask the mirror.
/** @return list<string> */
function publicMethods(string $class): array
{
    $names = array_map(
        fn (ReflectionMethod $m): string => $m->getName(),
        new ReflectionClass($class)->getMethods(ReflectionMethod::IS_PUBLIC),
    );
    sort($names);

    return $names;
}
assert(publicMethods(User::class) === ['__construct', '__debugInfo']);

// 4. Find the notes and read them.
#[Attribute(Attribute::TARGET_PROPERTY)]
final readonly class Label
{
    public function __construct(public string $text) {}
}
final class Contact
{
    #[Label('Your name')]
    public string $name = '';
    #[Label('Phone number')]
    public string $phone = '';
    public string $internal = '';
}
/** @return array<string, string> */
function labels(string $class): array
{
    $labels = [];
    foreach (new ReflectionClass($class)->getProperties() as $property) {
        foreach ($property->getAttributes(Label::class) as $attribute) {
            $labels[$property->getName()] = $attribute->newInstance()->text;
        }
    }

    return $labels;
}
assert(labels(Contact::class) === ['name' => 'Your name', 'phone' => 'Phone number']);

echo "All checks passed.\n";
