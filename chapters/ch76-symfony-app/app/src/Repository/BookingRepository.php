<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Booking;
use DateTimeImmutable;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/** @extends ServiceEntityRepository<Booking> */
final class BookingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Booking::class);
    }

    public function isFree(string $room, DateTimeImmutable $from, DateTimeImmutable $to): bool
    {
        $count = $this->createQueryBuilder('b')
            ->select('COUNT(b.id)')
            ->where('b.room = :room AND b.cancelled = false AND b.startsAt < :to AND b.endsAt > :from')
            ->setParameter('room', $room)
            ->setParameter('from', $from)
            ->setParameter('to', $to)
            ->getQuery()
            ->getSingleScalarResult();

        return (int) $count === 0;
    }
}
