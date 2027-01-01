<?php
/**
 * @var list<GuestBook\Entry> $entries
 * @var array<string, string> $errors
 * @var array{name: string, text: string} $typed
 * @var string $token
 */
?>
<h1><?= e($title) ?></h1>
<?php foreach ($errors as $field => $message): ?>
<p role="alert"><a href="#<?= e($field) ?>"><?= e($message) ?></a></p>
<?php endforeach ?>
<form method="post" action="/">
  <input type="hidden" name="token" value="<?= e($token) ?>">
  <label for="name">Name</label>
  <input id="name" name="name" autocomplete="name" value="<?= e($typed['name']) ?>">
  <label for="text">Message</label>
  <textarea id="text" name="text"><?= e($typed['text']) ?></textarea>
  <button>Sign</button>
</form>
<?php foreach ($entries as $entry): ?>
<article>
  <h2><?= e($entry->name) ?></h2>
  <p><?= nl2br(e($entry->text)) ?></p>
  <time datetime="<?= $entry->writtenAt->format(DATE_ATOM) ?>"><?= $entry->writtenAt->format('j F Y') ?></time>
</article>
<?php endforeach ?>
