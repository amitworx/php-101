<h1><?= $e($title) ?></h1>
<?php if ($problem !== null): ?>
    <p role="alert"><?= $e($problem) ?></p>
<?php endif ?>
<form method="post" action="<?= $e($action) ?>" enctype="multipart/form-data">
    <input type="hidden" name="csrf" value="<?= $e($csrf) ?>">
    <label for="title">Title</label>
    <input id="title" name="title" maxlength="120" required value="<?= $e($values['title']) ?>">
    <label for="text">Text</label>
    <textarea id="text" name="text" rows="12" required><?= $e($values['text']) ?></textarea>
    <?php if ($withPicture): ?>
        <label for="picture">Picture (JPEG, PNG or WebP, up to 2 MB)</label>
        <input id="picture" name="picture" type="file" accept="image/jpeg,image/png,image/webp">
    <?php endif ?>
    <button>Save</button>
</form>
