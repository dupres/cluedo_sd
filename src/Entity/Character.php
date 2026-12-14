<?php

namespace App\Entity;

use App\Repository\CharacterRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\ItemType;
use Symfony\Component\Serializer\Attribute\Groups as Groups;

#[ORM\Entity(repositoryClass: CharacterRepository::class)]
#[ORM\Table(name:'`character`')]
class Character
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['character:read', 'game:read', 'characterpower:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    #[Groups(['character:read', 'game:read'])]
    private ?string $name = null;

    #[ORM\Column(length: 50, nullable: true, enumType: ItemType::class)]
    #[Groups(['character:read', 'game:read'])]
    private ?ItemType $favoriteItemType = null;

    /**
     * @var Collection<int, Participation>
     */
    #[ORM\OneToMany(targetEntity: Participation::class, mappedBy: 'userCharacter')]
    private Collection $participations;

    /**
     * @var Collection<int, CharacterPower>
     */
    #[ORM\ManyToMany(targetEntity: CharacterPower::class, inversedBy: 'characters')]
    private Collection $powers;

    public function __construct()
    {
        $this->participations = new ArrayCollection();
        $this->powers = new ArrayCollection();
    }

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

    /**
     * @return Collection<int, Participation>
     */
    public function getParticipations(): Collection
    {
        return $this->participations;
    }

    public function addParticipation(Participation $participation): static
    {
        if (!$this->participations->contains($participation)) {
            $this->participations->add($participation);
            $participation->setUserCharacter($this);
        }

        return $this;
    }

    public function removeParticipation(Participation $participation): static
    {
        if ($this->participations->removeElement($participation)) {
            // set the owning side to null (unless already changed)
            if ($participation->getUserCharacter() === $this) {
                $participation->setUserCharacter(null);
            }
        }

        return $this;
    }

    /**
     * @return Collection<int, CharacterPower>
     */
    public function getPowers(): Collection
    {
        return $this->powers;
    }

    public function addPower(CharacterPower $power): static
    {
        if (!$this->powers->contains($power)) {
            $this->powers->add($power);
        }

        return $this;
    }

    public function removePower(CharacterPower $power): static
    {
        $this->powers->removeElement($power);

        return $this;
    }
}
