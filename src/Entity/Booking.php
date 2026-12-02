<?php

namespace App\Entity;

use App\Enum\BookingStatus;
use App\Enum\PaymentStatus;
use App\Repository\BookingRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: BookingRepository::class)]
class Booking
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?User $passenger = null;

    #[ORM\ManyToOne(inversedBy: 'bookings')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Trip $trip = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?TripStop $fromStop = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?TripStop $toStop = null;

    #[ORM\Column]
    private ?int $seats = null;

    #[ORM\Column]
    private ?string $price = null;

    #[ORM\Column(length: 30, enumType: BookingStatus::class)]
    private BookingStatus $status = BookingStatus::Confirmed;

    #[ORM\Column(length: 20, enumType: PaymentStatus::class)]
    private PaymentStatus $paymentStatus = PaymentStatus::Pending;

    #[ORM\Column]
    private ?\DateTimeImmutable $createdAt = null;

    #[ORM\Column(nullable: true)]
    private ?\DateTimeImmutable $cancelledAt = null;

    public function __construct()
    {
        $this->createdAt = new \DateTimeImmutable();
    }

    public function getId(): ?int { return $this->id; }

    public function getPassenger(): ?User { return $this->passenger; }
    public function setPassenger(?User $passenger): static { $this->passenger = $passenger; return $this; }

    public function getTrip(): ?Trip { return $this->trip; }
    public function setTrip(?Trip $trip): static { $this->trip = $trip; return $this; }

    public function getFromStop(): ?TripStop { return $this->fromStop; }
    public function setFromStop(?TripStop $fromStop): static { $this->fromStop = $fromStop; return $this; }

    public function getToStop(): ?TripStop { return $this->toStop; }
    public function setToStop(?TripStop $toStop): static { $this->toStop = $toStop; return $this; }

    public function getSeats(): ?int { return $this->seats; }
    public function setSeats(int $seats): static { $this->seats = $seats; return $this; }

    public function getPrice(): ?string { return $this->price; }
    public function setPrice(string $price): static { $this->price = $price; return $this; }

    public function getStatus(): BookingStatus { return $this->status; }
    public function setStatus(BookingStatus $status): static { $this->status = $status; return $this; }

    public function getPaymentStatus(): PaymentStatus { return $this->paymentStatus; }
    public function setPaymentStatus(PaymentStatus $status): static { $this->paymentStatus = $status; return $this; }

    public function getCreatedAt(): ?\DateTimeImmutable { return $this->createdAt; }
    public function setCreatedAt(\DateTimeImmutable $createdAt): static { $this->createdAt = $createdAt; return $this; }

    public function getCancelledAt(): ?\DateTimeImmutable { return $this->cancelledAt; }
    public function setCancelledAt(?\DateTimeImmutable $cancelledAt): static { $this->cancelledAt = $cancelledAt; return $this; }
}