<?php

namespace App\Entity;

use App\Enum\TripStatus;
use App\Repository\TripRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TripRepository::class)]
class Trip
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $driver = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Vehicle $vehicle = null;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private ?\DateTimeImmutable $departureAt = null;

    #[ORM\Column]
    private int $seatsOffered = 1;

    #[ORM\Column(length: 20, enumType: TripStatus::class)]
    private TripStatus $status = TripStatus::Scheduled;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private \DateTimeImmutable $createdAt;

    /** @var Collection<int, TripStop> */
    #[ORM\OneToMany(mappedBy: 'trip', targetEntity: TripStop::class)]
    private Collection $stops;

    /** @var Collection<int, Booking> */
    #[ORM\OneToMany(mappedBy: 'trip', targetEntity: Booking::class)]
    private Collection $bookings;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
        $this->stops = new ArrayCollection();
        $this->bookings = new ArrayCollection();
    }

    public function getId(): ?int { return $this->id; }

    public function getDriver(): ?User { return $this->driver; }
    public function setDriver(?User $driver): static { $this->driver = $driver; return $this; }

    public function getVehicle(): ?Vehicle { return $this->vehicle; }
    public function setVehicle(?Vehicle $vehicle): static { $this->vehicle = $vehicle; return $this; }

    public function getDepartureAt(): ?\DateTimeImmutable { return $this->departureAt; }
    public function setDepartureAt(\DateTimeImmutable $departureAt): static { $this->departureAt = $departureAt; return $this; }

    public function getSeatsOffered(): int { return $this->seatsOffered; }
    public function setSeatsOffered(int $seatsOffered): static { $this->seatsOffered = $seatsOffered; return $this; }

    public function getStatus(): TripStatus { return $this->status; }
    public function setStatus(TripStatus $status): static { $this->status = $status; return $this; }

    public function getCreatedAt(): \DateTimeImmutable { return $this->createdAt; }

    /** @return Collection<int, TripStop> */
    public function getStops(): Collection { return $this->stops; }

    public function addStop(TripStop $stop): static
    {
        if (!$this->stops->contains($stop)) {
            $this->stops->add($stop);
            $stop->setTrip($this);
        }
        return $this;
    }

    public function removeStop(TripStop $stop): static
    {
        if ($this->stops->removeElement($stop)) {
            if ($stop->getTrip() === $this) {
                $stop->setTrip(null);
            }
        }
        return $this;
    }

    /** @return Collection<int, Booking> */
    public function getBookings(): Collection { return $this->bookings; }

    public function addBooking(Booking $booking): static
    {
        if (!$this->bookings->contains($booking)) {
            $this->bookings->add($booking);
            $booking->setTrip($this);
        }
        return $this;
    }

    public function removeBooking(Booking $booking): static
    {
        if ($this->bookings->removeElement($booking)) {
            if ($booking->getTrip() === $this) {
                $booking->setTrip(null);
            }
        }
        return $this;
    }
}