<?php

namespace App\Repository;

use App\Entity\City;
use App\Entity\Trip;
use App\Entity\TripStop;
use App\Enum\TripStatus;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Trip>
 */
class TripRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Trip::class);
    }

    /** @return Trip[] */
    public function search(City $from, City $to, \DateTimeImmutable $day): array
    {
        $start = $day->setTime(0, 0);

        return $this->createQueryBuilder('t')
            ->innerJoin(TripStop::class, 'sf', 'WITH', 'sf.trip = t AND sf.city = :fromCity')
            ->innerJoin(TripStop::class, 'st', 'WITH', 'st.trip = t AND st.city = :toCity')
            ->andWhere('sf.stopOrder < st.stopOrder')
            ->andWhere('t.status = :status')
            ->andWhere('sf.arrivalAt >= :start AND sf.arrivalAt < :end')
            ->andWhere('sf.arrivalAt > :now')
            ->setParameter('fromCity', $from)
            ->setParameter('toCity', $to)
            ->setParameter('status', TripStatus::Scheduled->value)
            ->setParameter('start', $start)
            ->setParameter('end', $start->modify('+1 day'))
            ->setParameter('now', new \DateTimeImmutable())
            ->orderBy('sf.arrivalAt', 'ASC')
            ->getQuery()
            ->getResult();
    }
}