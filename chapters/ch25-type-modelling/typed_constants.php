<?php

declare(strict_types=1);

interface Exporter
{
    public const string EXTENSION = 'txt';
}

final class CsvExporter implements Exporter
{
    public const string EXTENSION = 'csv';
}

function fileName(string $base, string $exporter): string
{
    return $base . '.' . $exporter::EXTENSION;
}

echo fileName('orders', CsvExporter::class), "\n";
