<?php

declare(strict_types=1);

require __DIR__ . '/../app/src/Articles.php';
require __DIR__ . '/../app/src/ArticleAccess.php';

use Cms\{Article, ArticleAccess, Role, User};

// 1. Articles::byAuthor(int $authorId) with WHERE a.author_id = ?, and a route 'GET /my' with needUser().
// 2. canPublish stays as it is. New: Articles::unpublish(), a route, a button in the template, and a test.
// 3. WHERE a.published = 1 AND a.id < ? ORDER BY a.id DESC LIMIT 11. If an eleventh comes, there are older ones.

// 4. Every line of the table, for both kinds of articles.
$access = new ArticleAccess();
$people = ['visitor' => null, 'owner' => new User(1, 'Asha', Role::Author), 'other' => new User(2, 'Ben', Role::Author), 'editor' => new User(3, 'Cleo', Role::Editor)];
$article = fn (bool $published): Article => new Article(7, 1, 'Asha', 'Title', 'Text', $published, null);
$table = [
    //           published, draft, change, publish
    'visitor' => [true, false, false, false],
    'owner' => [true, true, true, false],
    'other' => [true, false, false, false],
    'editor' => [true, true, true, true],
];
foreach ($table as $who => $expected) {
    $user = $people[$who];
    assert($expected === [
        $access->canRead($user, $article(true)),
        $access->canRead($user, $article(false)),
        $access->canChange($user, $article(false)),
        $access->canPublish($user),
    ], $who);
}

echo "All checks passed.\n";
