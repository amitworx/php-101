<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title><?= $e($title) ?></title>
    <link rel="stylesheet" href="/style.css">
</head>
<body>
<header>
    <a href="/">Club news</a>
    <?php if ($user !== null): ?>
        <a href="/articles/new">New article</a>
        <form method="post" action="/logout">
            <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
            <button>Log out <?= $e($user->name) ?></button>
        </form>
    <?php else: ?>
        <a href="/login">Log in</a>
    <?php endif ?>
</header>
<main><?= $content ?></main>
</body>
</html>
