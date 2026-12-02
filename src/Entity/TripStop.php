<?php

namespace App\Entity;

use App\Repository\TripStopRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: TripStopRepository::class)]
#[ORM\UniqueConstraint(name: 'uniq_trip_stop_order', columns: ['trip_id', 'stop_order'])]
class TripStop
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne(inversedBy: 'stops')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Trip $trip = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?City $city = null;

    #[ORM\Column]
    private ?int $stopOrder = null;

    #[ORM\Column]
    private ?\DateTimeImmutable $arrivalAt = null;

    #[ORM\Column]
    private ?string $priceFromStart = null;

    public function getId(): ?int { return $this->id; }

    public function getTrip(): ?Trip { return $this->trip; }
    public function setTrip(?Trip $trip): static { $this->trip = $trip; return $this; }

    public function getCity(): ?City { return $this->city; }
    public function setCity(?City $city): static { $this->city = $city; return $this; }

    public function getStopOrder(): ?int { return $this->stopOrder; }
    public function setStopOrder(int $stopOrder): static { $this->stopOrder = $stopOrder; return $this; }

    public function getArrivalAt(): ?\DateTimeImmutable { return $this->arrivalAt; }
    public function setArrivalAt(\DateTimeImmutable $arrivalAt): static { $this->arrivalAt = $arrivalAt; return $this; }

    public function getPriceFromStart(): ?string { return $this->priceFromStart; }
    public function setPriceFromStart(string $priceFromStart): static { $this->priceFromStart = $priceFromStart; return $this; }
}
