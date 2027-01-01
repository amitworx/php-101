<?php

declare(strict_types=1);

function readXml(string $xml): SimpleXMLElement
{
    libxml_use_internal_errors(true);
    $result = simplexml_load_string($xml, options: LIBXML_NONET);

    if ($result === false) {
        $problem = trim(libxml_get_errors()[0]->message ?? 'unknown problem');
        libxml_clear_errors();
        throw new UnexpectedValueException("Bad XML: $problem");
    }

    return $result;
}

try {
    readXml('<order><item>Lamp</order>');
} catch (UnexpectedValueException $problem) {
    echo $problem->getMessage(), "\n";
}
