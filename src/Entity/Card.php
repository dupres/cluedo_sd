<?php

namespace App\Entity;

use App\Repository\CardRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use App\Enum\CardType;
use App\Enum\ItemType;
use Symfony\Component\Validator\Constraints\Length;
use Symfony\Component\Serializer\Attribute\Groups as Groups;

#[ORM\Entity(repositoryClass: CardRepository::class)]
class Card
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['card:read','game:read'])]
    private ?int $id = null;

    #[ORM\Column(length: 50)]
    #[Groups(['card:read','game:read'])]
    private ?string $name = null;

    #[ORM\Column(length: 50, enumType: CardType::class)]
    #[Groups(['card:read','game:read'])]
    private ?CardType $type = null;

    #[ORM\Column(length: 180, nullable: true)]
    #[Groups(['card:read'])]
    private ?string $itemEffect = null;

    #[ORM\Column(length: 50, nullable: true, enumType: ItemType::class)]
    #[Groups(['card:read'])]
    private ?ItemType $itemType = null;

    #[ORM\Column(length: 50, nullable: true)]
    #[Groups(['card:read'])]
    private ?string $subtitle = null;

    /**
     * @var Collection<int, Collects>
     */
    #[ORM\OneToMany(targetEntity: Collects::class, mappedBy: 'card')]
    private Collection $collects;

    public function __construct()
    {
        $this->collects = new ArrayCollection();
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

    public function getItemType(): ?ItemType
    {
        return $this->itemType;
    }

    public function setItemType(?ItemType $itemType): static
    {
        $this->itemType = $itemType;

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

    /**
     * @return Collection<int, Collects>
     */
    public function getCollects(): Collection
    {
        return $this->collects;
    }

    public function addCollect(Collects $collect): static
    {
        if (!$this->collects->contains($collect)) {
            $this->collects->add($collect);
            $collect->setCard($this);
        }

        return $this;
    }

    public function removeCollect(Collects $collect): static
    {
        if ($this->collects->removeElement($collect)) {
            // set the owning side to null (unless already changed)
            if ($collect->getCard() === $this) {
                $collect->setCard(null);
            }
        }

        return $this;
    }
}
