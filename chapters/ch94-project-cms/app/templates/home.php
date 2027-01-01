<h1>Club news</h1>
<?php if ($articles === []): ?>
    <p>There are no articles yet.</p>
<?php endif ?>
<ul>
    <?php foreach ($articles as $article): ?>
        <li><a href="/articles/<?= $article->id ?>"><?= $e($article->title) ?></a>, by <?= $e($article->author) ?></li>
    <?php endforeach ?>
</ul>
