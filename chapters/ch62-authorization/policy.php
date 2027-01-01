<?php

declare(strict_types=1);

final readonly class User
{
    public function __construct(public int $id, public string $name, public bool $isEditor = false) {}
}

final readonly class Article
{
    public function __construct(public int $id, public int $authorId, public bool $published) {}
}

final class NotAllowed extends RuntimeException {}

final class ArticlePolicy
{
    public function view(?User $user, Article $article): bool
    {
        return $article->published || ($user !== null && $this->belongsTo($user, $article));
    }

    public function edit(?User $user, Article $article): bool
    {
        return $user !== null && ($user->isEditor || ($this->belongsTo($user, $article) && !$article->published));
    }

    public function delete(?User $user, Article $article): bool
    {
        return $user !== null && $user->isEditor && !$article->published;
    }

    private function belongsTo(User $user, Article $article): bool
    {
        return $user->isEditor || $article->authorId === $user->id;
    }
}

function authorize(bool $allowed): void
{
    $allowed || throw new NotAllowed('You may not do that.');
}

$policy = new ArticlePolicy();
$people = ['visitor' => null, 'Asha' => new User(1, 'Asha'), 'Ben' => new User(2, 'Ben'), 'Cleo' => new User(3, 'Cleo', isEditor: true)];
$ashasDraft = new Article(10, authorId: 1, published: false);

foreach ($people as $name => $user) {
    echo str_pad($name, 8);
    foreach (['view', 'edit', 'delete'] as $action) {
        echo $action, ' ', $policy->$action($user, $ashasDraft) ? 'yes' : 'no ', '  ';
    }
    echo "\n";
}
try {
    authorize($policy->edit($people['Ben'], $ashasDraft));
} catch (NotAllowed $problem) {
    echo $problem->getMessage(), "\n";
}
