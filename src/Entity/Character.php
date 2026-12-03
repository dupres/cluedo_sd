<?php

namespace App\Entity;

use App\Repository\CharacterRepository;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\ItemType;

#[ORM\Entity(repositoryClass: CharacterRepository::class)]
#[ORM\Table(name:'`character`')]
class Character
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $name = null;

    #[ORM\Column(length: 50, nullable: true, enumType: ItemType::class)]
    private ?ItemType $favoriteItemType = null;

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

    public function getFavoriteItemType(): ?ItemType
    {
        return $this->favoriteItemType;
    }

    public function setFavoriteItemType(ItemType $favoriteItemType): static
    {
        $this->favoriteItemType = $favoriteItemType;

        return $this;
    }
}
