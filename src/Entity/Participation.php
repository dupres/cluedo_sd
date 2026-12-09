<?php

namespace App\Entity;

use App\Repository\ParticipationRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Symfony\Component\Serializer\Attribute\Groups as Groups;

#[ORM\Entity(repositoryClass: ParticipationRepository::class)]
class Participation
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['participation:read', 'game:read'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['participation:read', 'game:read'])]
    private ?bool $isBot = null;

    #[ORM\Column]
    #[Groups(['participation:read', 'game:read'])]
    private ?int $playOrder = null;

    #[ORM\Column]
    #[Groups(['participation:read', 'game:read'])]
    private ?bool $hasWon = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['participation:read', 'game:read'])]
    private ?int $eliminatedRound = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['participation:read', 'game:read'])]
    private ?int $cardsAcquired = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['participation:read', 'game:read'])]
    private ?int $hypothesesCount = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['participation:read', 'game:read'])]
    private ?int $cardsShown = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['participation:read', 'game:read'])]
    private ?int $cardsViewed = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['participation:read', 'game:read'])]
    private ?int $distanceWalked = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['participation:read', 'game:read'])]
    private ?int $destinationsReached = null;

    #[ORM\ManyToOne(inversedBy: 'participations')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['game:read'])]
    private ?User $user = null;

    #[ORM\ManyToOne(inversedBy: 'participations')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Game $game = null;

    #[ORM\ManyToOne(inversedBy: 'participations')]
    #[ORM\JoinColumn(nullable: false)]
    #[Groups(['game:read'])]
    private ?Character $userCharacter = null;

    /**
     * @var Collection<int, Collects>
     */
    #[ORM\OneToMany(targetEntity: Collects::class, mappedBy: 'participation', orphanRemoval: true)]
    #[Groups(['game:read'])]
    private Collection $collects;

    public function __construct()
    {
        $this->collects = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function isBot(): ?bool
    {
        return $this->isBot;
    }

    public function setIsBot(bool $isBot): static
    {
        $this->isBot = $isBot;

        return $this;
    }

    public function getPlayOrder(): ?int
    {
        return $this->playOrder;
    }

    public function setPlayOrder(int $playOrder): static
    {
        $this->playOrder = $playOrder;

        return $this;
    }

    public function hasWon(): ?bool
    {
        return $this->hasWon;
    }

    public function setHasWon(bool $hasWon): static
    {
        $this->hasWon = $hasWon;

        return $this;
    }

    public function getEliminatedRound(): ?int
    {
        return $this->eliminatedRound;
    }

    public function setEliminatedRound(?int $eliminatedRound): static
    {
        $this->eliminatedRound = $eliminatedRound;

        return $this;
    }

    public function getCardsAcquired(): ?int
    {
        return $this->cardsAcquired;
    }

    public function setCardsAcquired(?int $cardsAcquired): static
    {
        $this->cardsAcquired = $cardsAcquired;

        return $this;
    }

    public function getHypothesesCount(): ?int
    {
        return $this->hypothesesCount;
    }

    public function setHypothesesCount(?int $hypothesesCount): static
    {
        $this->hypothesesCount = $hypothesesCount;

        return $this;
    }

    public function getCardsShown(): ?int
    {
        return $this->cardsShown;
    }

    public function setCardsShown(?int $cardsShown): static
    {
        $this->cardsShown = $cardsShown;

        return $this;
    }

    public function getCardsViewed(): ?int
    {
        return $this->cardsViewed;
    }

    public function setCardsViewed(?int $cardsViewed): static
    {
        $this->cardsViewed = $cardsViewed;

        return $this;
    }

    public function getDistanceWalked(): ?int
    {
        return $this->distanceWalked;
    }

    public function setDistanceWalked(?int $distanceWalked): static
    {
        $this->distanceWalked = $distanceWalked;

        return $this;
    }

    public function getDestinationsReached(): ?int
    {
        return $this->destinationsReached;
    }

    public function setDestinationsReached(?int $destinationsReached): static
    {
        $this->destinationsReached = $destinationsReached;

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

    public function getGame(): ?Game
    {
        return $this->game;
    }

    public function setGame(?Game $game): static
    {
        $this->game = $game;

        return $this;
    }

    public function getUserCharacter(): ?Character
    {
        return $this->userCharacter;
    }

    public function setUserCharacter(?Character $userCharacter): static
    {
        $this->userCharacter = $userCharacter;

        return $this;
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
            $collect->setParticipation($this);
        }

        return $this;
    }

    public function removeCollect(Collects $collect): static
    {
        if ($this->collects->removeElement($collect)) {
            // set the owning side to null (unless already changed)
            if ($collect->getParticipation() === $this) {
                $collect->setParticipation(null);
            }
        }

        return $this;
    }
}
