<?php


namespace App\Entity;

use App\Repository\ReservationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Validator\Constraints as Assert;
use App\Enum\Status as ReservationStatus;

#[ORM\Entity(repositoryClass: ReservationRepository::class)]
class Reservation
{
    #[Assert\Expression(
        "this.getStartTime() < this.getEndTime()",
        message: "End time must be after start time."
    )]

    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?\DateTime $startTime = null;

    #[ORM\Column]
    #[Assert\GreaterThan(propertyPath: "startTime", message: "End time must be after start time.")]
    private ?\DateTime $endTime = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    private ?User $user = null;

    #[ORM\Column]
    private ?ReservationStatus $status = null;

    #[ORM\ManyToOne(inversedBy: 'reservations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Room $room;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getStartTime(): ?\DateTime
    {
        return $this->startTime;
    }

    public function setStartTime(\DateTime $startTime): static
    {
        $this->startTime = $startTime;

        return $this;
    }

    public function getEndTime(): ?\DateTime
    {
        return $this->endTime;
    }

    public function setEndTime(\DateTime $endTime): static
    {
        $this->endTime = $endTime;

        return $this;
    }

    public function getUser(): ?User
    {
        return $this->user;
    }

    public function setUser(?User $user): static
    {
        $this->user = $user;

        return $this;
    }

    public function getStatus(): ?ReservationStatus
    {
        return $this->status;
    }

    public function setStatus(?ReservationStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getLiveStatus(): string
    {
        $now = new \DateTimeImmutable();

        if ($this->status === ReservationStatus::Cancelled) {
            return 'cancelled';
        }

        if ($now < $this->startTime) {
            return 'upcoming';
        }

        if ($now >= $this->startTime && $now <= $this->endTime) {
            return 'active';
        }

        return 'finished';
    }

    public function getRoom(): ?Room
    {
        return $this->room;
    }

    public function setRoom(?Room $room): static
    {
        $this->room = $room;

        return $this;
    }

}
