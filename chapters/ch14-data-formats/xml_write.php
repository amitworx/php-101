<?php

declare(strict_types=1);

$writer = new XMLWriter();
$writer->openMemory();
$writer->setIndent(true);
$writer->startDocument('1.0', 'UTF-8');
$writer->startElement('order');
$writer->writeAttribute('id', '501');
$writer->writeElement('customer', 'Salt & Smoke');
$writer->writeElement('total', '1250');
$writer->endElement();

echo $writer->outputMemory();
