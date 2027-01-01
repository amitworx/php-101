<?php $fruits = ['apples' => 12, 'bananas' => 0]; ?>
<ul>
<?php foreach ($fruits as $name => $amount): ?>
    <li>
        <?= $name ?>:
<?php if ($amount > 0): ?>
        <?= $amount ?> left
<?php else: ?>
        sold out
<?php endif; ?>
    </li>
<?php endforeach; ?>
</ul>
