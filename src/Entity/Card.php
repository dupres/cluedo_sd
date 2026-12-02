<?php

namespace App\Entity;

use App\Repository\CardRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\CardType;

#[ORM\Entity(repositoryClass: CardRepository::class)]
class Card
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    private ?string $name = null;

    #[ORM\Column(length: 50, enumType: CardType::class)]
    private ?CardType $type = null;

    #[ORM\Column(length: 180, nullable: true)]
    private ?string $itemEffect = null;

    #[ORM\Column(nullable: true)]
    private ?int $itemTypeId = null;

    #[ORM\Column(length: 50, nullable: true)]
    private ?string $subtitle = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getName(): ?string
    {
        return $this->name;
    }

    public function setName(string $name): static
    {
        $this->name = $name;

        return $this;
    }

    public function getType(): ?CardType
    {
        return $this->type;
    }

    public function setType(CardType $type): static
    {
        $this->type = $type;

        return $this;
    }

    public function getItemEffect(): ?string
    {
        return $this->itemEffect;
    }

    public function setItemEffect(?string $itemEffect): static
    {
        $this->itemEffect = $itemEffect;

        return $this;
    }

    public function getItemTypeId(): ?int
    {
        return $this->itemTypeId;
    }

    public function setItemTypeId(?int $itemTypeId): static
    {
        $this->itemTypeId = $itemTypeId;

        return $this;
    }

    public function getSubtitle(): ?string
    {
        return $this->subtitle;
    }

    public function setSubtitle(?string $subtitle): static
    {
        $this->subtitle = $subtitle;

        return $this;
    }

    public function isClue():bool{
        return in_array($this->getType(), [CardType::Monster, CardType::Place, CardType::Suspect], true);
    }
}
