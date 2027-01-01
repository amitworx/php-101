<?php

declare(strict_types=1);

use PHPUnit\Framework\TestCase;

final class MessagesTest extends TestCase
{
    public function testVague(): void
    {
        self::assertTrue(['tea', 'milk'] === ['tea', 'sugar']);
    }

    public function testPrecise(): void
    {
        self::assertSame(['tea', 'sugar'], ['tea', 'milk']);
    }
}
