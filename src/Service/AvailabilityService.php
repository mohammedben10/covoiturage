<?php

namespace App\Service;

use App\Entity\Trip;
use App\Repository\BookingRepository;

class AvailabilityService
{
    public function __construct(private BookingRepository $bookingRepo)
    {
    }

    /**
     * Calcule le nombre de places libres sur un tronçon donné.
     */
    public function freeSeats(Trip $trip, int $fromOrder, int $toOrder): int
    {
        if ($toOrder <= $fromOrder) {
            throw new \InvalidArgumentException('toOrder must be > fromOrder');
        }

        $bookings = $this->bookingRepo->findActiveByTrip($trip);
        $maxTaken = 0;

        // On parcourt chaque petit tronçon entre fromOrder et toOrder
        for ($segment = $fromOrder; $segment < $toOrder; $segment++) {
            $taken = 0;
            foreach ($bookings as $b) {
                // Si la réservation occupe ce petit tronçon
                if ($b->getFromStop()->getStopOrder() <= $segment
                    && $b->getToStop()->getStopOrder() > $segment) {
                    $taken += $b->getSeats();
                }
            }
            // On garde le tronçon le plus chargé (le maximum)
            $maxTaken = max($maxTaken, $taken);
        }

        return $trip->getSeatsOffered() - $maxTaken;
    }

    public function hasAvailability(Trip $trip, int $fromOrder, int $toOrder, int $seats = 1): bool
    {
        return $this->freeSeats($trip, $fromOrder, $toOrder) >= $seats;
    }
}