<?php

declare(strict_types=1);

namespace Book\Tests;

use Book\Tools\ListingRunner;
use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

/** Every listing in the book must print exactly what the book shows. */
final class ListingsTest extends TestCase
{
    /** @var array<string, array{output: string, exit: int}> */
    private static array $results = [];

    public static function setUpBeforeClass(): void
    {
        $canRun = array_filter(ListingRunner::all(), static fn (string $p): bool => ListingRunner::skipReason($p) === null);
        self::$results = ListingRunner::run(array_values($canRun));
    }

    /** @return iterable<string, array{string}> */
    public static function paths(): iterable
    {
        foreach (ListingRunner::all() as $path) {
            yield $path => [$path];
        }
    }

    #[DataProvider('paths')]
    public function testListing(string $path): void
    {
        $reason = ListingRunner::skipReason($path);
        if ($reason !== null) {
            self::markTestSkipped($reason);
        }

        ['output' => $output, 'exit' => $exit] = self::$results[$path];
        if (str_contains($path, '/solutions/')) {
            self::assertStringEndsWith("All checks passed.\n", $output);
        } elseif (ListingRunner::varies($path)) {
            $recorded = (string) file_get_contents(ListingRunner::ROOT . '/chapters/' . substr($path, 0, -4) . '.out');
            if (str_contains($recorded, 'Fatal error: ')) {
                // This listing shows an error on purpose, so it has to fail here as well.
                self::assertSame(255, $exit);
                self::assertStringContainsString('Fatal error: ', $output);
            } else {
                self::assertSame(0, $exit, $output);
            }
        } else {
            self::assertStringEqualsFile(ListingRunner::ROOT . '/chapters/' . substr($path, 0, -4) . '.out', $output);
        }
    }
}
