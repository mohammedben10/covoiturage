<?php

namespace App\Service;

use App\Entity\Booking;
use App\Entity\Trip;
use App\Entity\TripStop;
use App\Entity\User;
use App\Enum\BookingStatus;
use App\Enum\PaymentStatus;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\DBAL\LockMode;

class BookingService
{
    public function __construct(
        private EntityManagerInterface $em,
        private AvailabilityService $availability,
    ) {
    }

    public function book(User $passenger, Trip $trip, TripStop $from, TripStop $to, int $seats): Booking
    {
        // On ouvre une transaction
        return $this->em->wrapInTransaction(function () use ($passenger, $trip, $from, $to, $seats) {
            
            // On bloque la ligne du trajet (les autres requêtes attendront)
            $this->em->lock($trip, LockMode::PESSIMISTIC_WRITE);

            // On vérifie les places disponibles avec le service
            if (!$this->availability->hasAvailability($trip, $from->getStopOrder(), $to->getStopOrder(), $seats)) {
                throw new \DomainException('Pas assez de places sur ce tronçon.');
            }

            // On calcule le prix (différence entre les étapes)
            $price = (float) $to->getPriceFromStart() - (float) $from->getPriceFromStart();
            $total = number_format($price * $seats, 2, '.', '');

            $b = (new Booking())
                ->setPassenger($passenger)
                ->setTrip($trip)
                ->setFromStop($from)
                ->setToStop($to)
                ->setSeats($seats)
                ->setPrice($total)
                ->setStatus(BookingStatus::Confirmed)
                ->setPaymentStatus(PaymentStatus::Pending);

            $this->em->persist($b);
            return $b;
        });
    }
}