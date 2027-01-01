<?php

declare(strict_types=1);

/** @var ?ContactForm $form */

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** The attributes and the message for a field with a problem. */
function problem(?ContactForm $form, string $field): array
{
    $message = $form?->errors[$field] ?? null;

    return $message === null
        ? ['', '']
        : [" aria-invalid=\"true\" aria-describedby=\"$field-error\"",
            "\n  <p class=\"error\" id=\"$field-error\">" . e($message) . '</p>'];
}
?>
<!doctype html>
<html lang="en">
<title><?= $form === null ? '' : 'Error: ' ?>Contact us</title>
<h1>Contact us</h1>
<?php if ($form !== null): ?>
<div role="alert">
  <h2>Please check <?= count($form->errors) ?> field(s)</h2>
  <ul>
<?php foreach ($form->errors as $field => $message): ?>
    <li><a href="#<?= e($field) ?>"><?= e($message) ?></a></li>
<?php endforeach ?>
  </ul>
</div>
<?php endif ?>
<form method="post" action="/contact.php" novalidate>
  <?php [$attributes, $message] = problem($form, 'name') ?>
<label for="name">Name</label>
  <input id="name" name="name" autocomplete="name" value="<?= e($form->name ?? '') ?>"<?= $attributes ?>><?= $message, "\n" ?>
  <?php [$attributes, $message] = problem($form, 'email') ?>
<label for="email">Email</label>
  <input id="email" name="email" type="email" autocomplete="email" value="<?= e($form->email ?? '') ?>"<?= $attributes ?>><?= $message, "\n" ?>
  <?php [$attributes, $message] = problem($form, 'topic') ?>
<label for="topic">Topic</label>
  <select id="topic" name="topic"<?= $attributes ?>>
    <option value="">Please choose</option>
<?php foreach (ContactForm::TOPICS as $key => $label): ?>
    <option value="<?= e($key) ?>"<?= ($form->topic ?? '') === $key ? ' selected' : '' ?>><?= e($label) ?></option>
<?php endforeach ?>
  </select><?= $message, "\n" ?>
  <?php [$attributes, $message] = problem($form, 'message') ?>
<label for="message">Message</label>
  <textarea id="message" name="message"<?= $attributes ?>><?= e($form->message ?? '') ?></textarea><?= $message, "\n" ?>
  <button>Send</button>
</form>
