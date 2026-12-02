<?php

namespace App\Repository;

use App\Entity\Booking;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Booking>
 */
class BookingRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Booking::class);
    }

    // ... (d'autres méthodes si Symfony en a généré)

    // 👇 COLLE ÇA JUSTE ICI 👇
    public function findActiveByTrip(\App\Entity\Trip $trip): array
    {
        return $this->createQueryBuilder('b')
            ->andWhere('b.trip = :trip')
            ->andWhere('b.status = :status')
            ->setParameter('trip', $trip)
            ->setParameter('status', \App\Enum\BookingStatus::Confirmed)
            ->getQuery()
            ->getResult();
    }
}