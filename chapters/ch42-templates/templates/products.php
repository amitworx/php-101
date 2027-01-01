<?php
/**
 * @var list<array{name: string, price: int}> $products
 */
?>
<h1>Our products</h1>
<?php if ($products === []): ?>
<p>Nothing here yet.</p>
<?php else: ?>
<ul>
<?php foreach ($products as $product): ?>
  <li><?= e($product['name']) ?>: <?= number_format($product['price']) ?> rupees</li>
<?php endforeach ?>
</ul>
<?php endif ?>
