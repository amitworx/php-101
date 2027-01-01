<?php

declare(strict_types=1);

$page = Dom\HTMLDocument::createFromString(
    '<!DOCTYPE html><title>Shop</title><p class="price">799</p><p class="price">4500</p>',
);

foreach ($page->querySelectorAll('p.price') as $price) {
    echo $price->textContent, "\n";
}
