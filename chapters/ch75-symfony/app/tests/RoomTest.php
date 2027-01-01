<?php

declare(strict_types=1);

namespace App\Tests;

use Symfony\Bundle\FrameworkBundle\Console\Application;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Console\Tester\CommandTester;

final class RoomTest extends WebTestCase
{
    public function testTheSmallestRoomComesFirst(): void
    {
        $crawler = self::createClient()->request('GET', '/rooms?people=10');

        self::assertResponseIsSuccessful();
        self::assertSelectorTextContains('h1', 'Rooms for 10 people');
        self::assertSame('The Garden Room, 12 seats, with a screen', $crawler->filter('li')->first()->text());
        self::assertCount(3, $crawler->filter('li'));
    }

    public function testNothingIsBigEnough(): void
    {
        self::createClient()->request('GET', '/rooms?people=500');

        self::assertSelectorTextContains('li', 'nothing that big');
    }

    public function testNonsenseIsRefused(): void
    {
        self::createClient()->request('GET', '/rooms?people=lots');

        self::assertResponseStatusCodeSame(404);
    }

    public function testOneRoomAsJson(): void
    {
        $client = self::createClient();
        $client->request('GET', '/rooms/garden.json');

        self::assertJsonStringEqualsJsonString(
            '{"slug":"garden","name":"The Garden Room","seats":12,"hasScreen":true}',
            (string) $client->getResponse()->getContent(),
        );
    }

    public function testTheCommand(): void
    {
        $command = new CommandTester(new Application(self::bootKernel())->find('app:find-room'));
        $command->execute(['people' => '13', '--screen' => true]);

        $command->assertCommandIsSuccessful();
        self::assertStringContainsString('The Hall', $command->getDisplay());
    }
}
