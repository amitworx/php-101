<?php

declare(strict_types=1);

namespace App\Tests;

use App\Entity\Booking;
use App\Message\BookingMade;
use DateTimeImmutable;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\ORM\Tools\SchemaTool;
use Symfony\Bundle\FrameworkBundle\KernelBrowser;
use Symfony\Bundle\FrameworkBundle\Test\WebTestCase;
use Symfony\Component\Messenger\Transport\InMemory\InMemoryTransport;

final class BookingTest extends WebTestCase
{
    private KernelBrowser $client;
    private EntityManagerInterface $entities;

    protected function setUp(): void
    {
        $this->client = self::createClient();
        $this->entities = self::getContainer()->get(EntityManagerInterface::class);
        $tables = $this->entities->getMetadataFactory()->getAllMetadata();
        $tool = new SchemaTool($this->entities);
        $tool->dropSchema($tables);
        $tool->createSchema($tables);
    }

    public function testWithoutLoginNobodyBooks(): void
    {
        $this->client->request('GET', '/bookings/new');

        self::assertResponseStatusCodeSame(401);
    }

    public function testBookingARoom(): void
    {
        $this->book('asha@example.com', '10:00', '11:00');

        self::assertResponseRedirects('/rooms');
        $booking = $this->entities->getRepository(Booking::class)->findOneBy([]);
        self::assertSame('asha@example.com', $booking?->owner);
        $queue = self::getContainer()->get('messenger.transport.async');
        self::assertInstanceOf(InMemoryTransport::class, $queue);
        self::assertEquals([new BookingMade(1)], array_map(fn ($envelope) => $envelope->getMessage(), $queue->getSent()));
    }

    public function testTwoMeetingsCantOverlap(): void
    {
        $this->entities->persist($this->booking('ben@example.com', '10:30', '12:00'));
        $this->entities->flush();

        $this->book('asha@example.com', '10:00', '11:00');

        self::assertResponseStatusCodeSame(422);
        self::assertSelectorTextContains('form', 'already taken');
    }

    public function testOneAfterTheOtherIsFine(): void
    {
        $this->entities->persist($this->booking('ben@example.com', '11:00', '12:00'));
        $this->entities->flush();

        $this->book('asha@example.com', '10:00', '11:00');

        self::assertResponseRedirects('/rooms');
    }

    public function testOnlyOwnerAndOfficeMayCancel(): void
    {
        $this->entities->persist($booking = $this->booking('ben@example.com', '10:00', '11:00'));
        $this->entities->flush();

        $this->logIn('asha@example.com')->request('POST', "/bookings/$booking->id/cancel");

        self::assertResponseStatusCodeSame(403);
    }

    private function logIn(string $email): KernelBrowser
    {
        $people = self::getContainer()->get('security.user.provider.concrete.people');

        return $this->client->loginUser($people->loadUserByIdentifier($email));
    }

    private function book(string $email, string $from, string $to): void
    {
        $this->logIn($email)->request('GET', '/bookings/new');
        $this->client->submitForm('Book', [
            'booking[room]' => 'garden',
            'booking[title]' => 'Planning',
            'booking[startsAt]' => "2099-03-06T$from",
            'booking[endsAt]' => "2099-03-06T$to",
        ]);
    }

    private function booking(string $owner, string $from, string $to): Booking
    {
        $day = new DateTimeImmutable('2099-03-06');

        return new Booking('garden', 'Breakfast', $owner, $day->modify($from), $day->modify($to));
    }
}
