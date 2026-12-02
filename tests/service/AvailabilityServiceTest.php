<?php

namespace App\Tests\Service;

use App\Entity\Booking;
use App\Entity\Trip;
use App\Entity\TripStop;
use App\Repository\BookingRepository;
use App\Service\AvailabilityService;
use PHPUnit\Framework\TestCase;

class AvailabilityServiceTest extends TestCase
{
    // Petite fonction pour créer une étape facilement
    private function createStop(int $order): TripStop
    {
        $stop = new TripStop();
        $stop->setStopOrder($order);
        return $stop;
    }

    // Petite fonction pour créer une réservation
    private function createBooking(int $from, int $to, int $seats): Booking
    {
        return (new Booking())
            ->setFromStop($this->createStop($from))
            ->setToStop($this->createStop($to))
            ->setSeats($seats);
    }

    public function testFreeSeatsWhenTripIsEmpty(): void
    {
        $trip = (new Trip())->setSeatsOffered(3);
        $repo = $this->createMock(BookingRepository::class);
        $repo->method('findActiveByTrip')->willReturn([]); // Aucune réservation

        $service = new AvailabilityService($repo);
        
        // Sur le trajet complet, on doit avoir 3 places
        $this->assertSame(3, $service->freeSeats($trip, 0, 2));
    }

    public function testFreeSeatsWithPartialBookings(): void
    {
        $trip = (new Trip())->setSeatsOffered(3);
        $repo = $this->createMock(BookingRepository::class);
        
        // On simule l'exemple : Ali (0->2), Sara (0->1), Omar (1->2)
        $repo->method('findActiveByTrip')->willReturn([
            $this->createBooking(0, 2, 1),
            $this->createBooking(0, 1, 1),
            $this->createBooking(1, 2, 1),
        ]);

        $service = new AvailabilityService($repo);

        // Ali + Sara = 2 places prises sur le 1er tronçon
        // Ali + Omar = 2 places prises sur le 2ème tronçon
        // Le max est 2. Capacité (3) - Max (2) = 1 place libre.
        $this->assertSame(1, $service->freeSeats($trip, 0, 2));
    }

    public function testNoAvailabilityWhenSegmentIsFull(): void
    {
        $trip = (new Trip())->setSeatsOffered(2);
        $repo = $this->createMock(BookingRepository::class);
        
        // Un passager a réservé les 2 places du premier tronçon
        $repo->method('findActiveByTrip')->willReturn([
            $this->createBooking(0, 1, 2),
        ]);

        $service = new AvailabilityService($repo);

        // Il ne doit plus rester de place pour quelqu'un qui veut faire ce tronçon
        $this->assertFalse($service->hasAvailability($trip, 0, 1, 1));
    }
}