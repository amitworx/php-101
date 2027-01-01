<article>
    <h1><?= $e($article->title) ?></h1>
    <p>By <?= $e($article->author) ?><?= $article->published ? '' : ' (draft)' ?></p>
    <?php if ($article->picture !== null): ?>
        <img src="/pictures/<?= $e($article->picture) ?>" alt="">
    <?php endif ?>
    <?php foreach (preg_split('/\R{2,}/', $article->text) as $paragraph): ?>
        <p><?= nl2br($e($paragraph)) ?></p>
    <?php endforeach ?>
</article>
<?php if ($canChange): ?>
    <a href="/articles/<?= $article->id ?>/edit">Change</a>
<?php endif ?>
<?php if ($canPublish): ?>
    <form method="post" action="/articles/<?= $article->id ?>/publish">
        <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
        <button>Publish</button>
    </form>
<?php endif ?>
