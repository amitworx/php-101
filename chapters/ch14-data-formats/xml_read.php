<?php

declare(strict_types=1);

$xml = <<<XML
    <library>
        <book isbn="111"><title>River Songs</title><price>350</price></book>
        <book isbn="222"><title>Night &amp; Day</title><price>499</price></book>
    </library>
    XML;

$library = simplexml_load_string($xml);

foreach ($library->book as $book) {
    echo $book['isbn'], ': ', $book->title, ' costs ', (int) $book->price, "\n";
}

$cheap = $library->xpath('book[price < 400]/title');
echo 'Under 400: ', $cheap[0], "\n";
