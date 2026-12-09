<?php

namespace App\Entity;

use App\Repository\CollectsRepository;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups as Groups;

#[ORM\Entity(repositoryClass: CollectsRepository::class)]
class Collects
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['collects:read','game:read'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['collects:read','game:read'])]
    private ?int $acquisitionRound = null;

    #[ORM\ManyToOne(inversedBy: 'collects')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Participation $participation = null;

    #[ORM\ManyToOne(inversedBy: 'collects')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['game:read'])]
    private ?Card $card = null;

    public function getId(): ?int
    {
        return $this->id;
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

    public function getParticipation(): ?Participation
    {
        return $this->participation;
    }

    public function setParticipation(?Participation $participation): static
    {
        $this->participation = $participation;

        return $this;
    }

    public function getCard(): ?Card
    {
        return $this->card;
    }

    public function setCard(?Card $card): static
    {
        $this->card = $card;

        return $this;
    }
}
