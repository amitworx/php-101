<?php

declare(strict_types=1);

interface Exporter
{
    /** @param list<array<string, scalar>> $rows */
    public function export(array $rows): string;
}

final class JsonExporter implements Exporter
{
    public function export(array $rows): string { return json_encode($rows, JSON_THROW_ON_ERROR); }
}

final class TextExporter implements Exporter
{
    public function export(array $rows): string
    {
        return implode("\n", array_map(fn (array $row): string => implode(' | ', $row), $rows));
    }
}

final class ExporterFactory
{
    public function forFormat(string $format): Exporter
    {
        return match ($format) {
            'json' => new JsonExporter(),
            'txt' => new TextExporter(),
            default => throw new InvalidArgumentException("I can't write \"$format\" files."),
        };
    }
}

$rows = [['name' => 'Lamp', 'price' => 799], ['name' => 'Desk', 'price' => 4500]];
foreach (['json', 'txt'] as $format) {
    echo new ExporterFactory()->forFormat($format)->export($rows), "\n";
}
