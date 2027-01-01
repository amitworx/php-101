<?php

declare(strict_types=1);

function e(string $text): string
{
    return htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

$words = is_string($_GET['q'] ?? null) ? trim($_GET['q']) : '';
$books = ['River Songs', 'Night Train', 'The River at Night'];
$found = $words === '' ? [] : array_filter($books, fn (string $b): bool => mb_stripos($b, $words) !== false);
?>
<form action="/search.php">
  <label for="q">Search for books</label>
  <input type="search" id="q" name="q" value="<?= e($words) ?>">
  <button>Search</button>
</form>
<?php if ($words !== ''): ?>
<p><?= count($found) ?> results for "<?= e($words) ?>"</p>
<ul>
<?php foreach ($found as $book): ?>
  <li><?= e($book) ?></li>
<?php endforeach ?>
</ul>
<?php endif ?>
