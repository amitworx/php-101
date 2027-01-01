<?php

declare(strict_types=1);

trait Likeable
{
    private int $likes = 0;

    public function like(): void
    {
        $this->likes++;
    }

    public function likes(): int
    {
        return $this->likes;
    }
}

final class Article
{
    use Likeable;

    public function __construct(public readonly string $title) {}
}

final class Photo
{
    use Likeable;
}

$article = new Article('Ten easy breakfasts');
$article->like();
$article->like();
$photo = new Photo();
$photo->like();

echo "Article: {$article->likes()}, photo: {$photo->likes()}\n";
var_dump(in_array(Likeable::class, class_uses($article), true));
