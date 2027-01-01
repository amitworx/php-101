<?php

declare(strict_types=1);

require_once __DIR__ . '/../../../tools/Site.php';

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\TestCase;

final class OrderApiTest extends TestCase
{
    private static ?Site $site = null;

    public static function setUpBeforeClass(): void
    {
        self::$site = new Site(__DIR__ . '/../site', __DIR__ . '/../site/index.php');
    }

    public static function tearDownAfterClass(): void
    {
        self::$site = null;
    }

    public function testShowsAnOrderAsJson(): void
    {
        $answer = self::$site->get('/orders/10', ['X-Key' => 'key-asha']);

        self::assertSame(200, $answer->status);
        self::assertStringStartsWith('application/json', $answer->header('Content-Type'));
        self::assertSame(['id' => 10, 'owner' => 1, 'total' => 300], json_decode($answer->body, true));
    }

    #[DataProvider('access')]
    public function testAccess(string $who, string $method, string $path, int $expected): void
    {
        $headers = $who === 'nobody' ? [] : ['X-Key' => "key-$who"];

        self::assertSame($expected, self::$site->send($method, $path, $headers)->status);
    }

    /** @return iterable<string, array{string, string, string, int}> */
    public static function access(): iterable
    {
        foreach ([
            ['nobody', 'GET', '/orders/10', 401],
            ['asha', 'GET', '/orders/10', 200],
            ['ben', 'GET', '/orders/10', 404],
            ['admin', 'GET', '/orders/10', 200],
            ['nobody', 'DELETE', '/orders/10', 401],
            ['asha', 'DELETE', '/orders/10', 403],
            ['ben', 'DELETE', '/orders/10', 404],
            ['admin', 'DELETE', '/orders/10', 204],
        ] as [$who, $method, $path, $expected]) {
            yield "$who $method gives $expected" => [$who, $method, $path, $expected];
        }
    }
}
