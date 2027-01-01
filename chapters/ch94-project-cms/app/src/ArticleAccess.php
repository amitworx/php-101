<?php

declare(strict_types=1);

namespace Cms;

enum Role: string
{
    case Author = 'author';
    case Editor = 'editor';
}

final readonly class User
{
    public function __construct(public int $id, public string $name, public Role $role) {}
}

final readonly class ArticleAccess
{
    public function canRead(?User $user, Article $article): bool
    {
        return $article->published || $this->canChange($user, $article);
    }

    public function canChange(?User $user, Article $article): bool
    {
        return $user !== null && ($user->role === Role::Editor || $user->id === $article->authorId);
    }

    public function canPublish(?User $user): bool
    {
        return $user?->role === Role::Editor;
    }
}
