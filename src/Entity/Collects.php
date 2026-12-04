<?php

namespace App\Entity;

use App\Repository\CollectsRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: CollectsRepository::class)]
class Collects
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column]
    private ?int $participationId = null;

    #[ORM\Column]
    private ?int $cardId = null;

    #[ORM\Column]
    private ?int $acquisitionRound = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getParticipationId(): ?int
    {
        return $this->participationId;
    }

    public function setParticipationId(int $participationId): static
    {
        $this->participationId = $participationId;

        return $this;
    }

    public function getCardId(): ?int
    {
        return $this->cardId;
    }

    public function setCardId(int $cardId): static
    {
        $this->cardId = $cardId;

        return $this;
    }

    public function getAcquisitionRound(): ?int
    {
        return $this->acquisitionRound;
    }

    public function setAcquisitionRound(int $acquisitionRound): static
    {
        $this->acquisitionRound = $acquisitionRound;

        return $this;
    }
}
