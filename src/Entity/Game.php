<?php

namespace App\Entity;

use App\Repository\GameRepository;
use DateTimeImmutable;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;
use Exception;
use LogicException;
use App\Enum\GameStatus;
use Symfony\Component\Clock\Clock;
use Symfony\Component\Serializer\Attribute\Groups as Groups;

#[ORM\Entity(repositoryClass: GameRepository::class)]
class Game
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    #[Groups(['game:read'])]
    private ?int $id = null;

    #[ORM\Column]
    #[Groups(['game:read'])]
    private ?DateTimeImmutable $createdAt = null;

    #[ORM\Column(length: 50, enumType: GameStatus::class)]
    #[Groups(['game:read'])]
    private ?GameStatus $status = null;

    #[ORM\Column]
    #[Groups(['game:read'])]
    private ?int $playersCount = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['game:read'])]
    private ?DateTimeImmutable $startedAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['game:read'])]
    private ?DateTimeImmutable $endedAt = null;

    #[ORM\Column(nullable: true)]
    #[Groups(['game:read'])]
    private ?int $rounds = null;

    /**
     * @var Collection<int, Participation>
     */
    #[ORM\OneToMany(targetEntity: Participation::class, mappedBy: 'game', orphanRemoval: true)]
    #[Groups(['game:read'])]
    private Collection $participations;

    public function __construct()
    {
        $this->participations = new ArrayCollection();
        $this->status = GameStatus::Created;
        $this->createdAt = Clock::get()->now();
        $this->rounds = 0;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCreatedAt(): ?DateTimeImmutable
    {
        return $this->createdAt;
    }

    public function getStatus(): ?GameStatus
    {
        return $this->status;
    }

    public function getPlayersCount(): ?int
    {
        return $this->playersCount;
    }

    public function setPlayersCount(int $playersCount): static
    {
        $this->playersCount = $playersCount;

        return $this;
    }

    public function start(): void
    {
        if ($this->getEndedAt() !== null)
            throw new LogicException("Unabled to start game : game was already ended");
        if ($this->getStartedAt() !== null)
            throw new LogicException("Unable to start game : game was already started");

        $this->status = GameStatus::Started;
        $this->startedAt = Clock::get()->now();
    }

    public function getStartedAt(): ?DateTimeImmutable
    {
        return $this->startedAt;
    }

    public function end(): void
    {
        if ($this->getStartedAt() === null)
            throw new LogicException("Unable to end game : game not started");

        if ($this->getEndedAt() !== null)
            throw new LogicException("Unable to end game : game already ended");
        
        $this->status = GameStatus::Ended;
        $this->endedAt = Clock::get()->now();
    }

    public function getEndedAt(): ?DateTimeImmutable
    {
        return $this->endedAt;
    }

    public function getRounds(): ?int
    {
        return $this->rounds;
    }

    public function setRounds(?int $rounds): static
    {
        $this->rounds = $rounds;

        return $this;
    }

    public function isFinished(): bool
    {
        return $this->getStatus() === GameStatus::Ended;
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
            $participation->setGame($this);
        }

        return $this;
    }

    public function removeParticipation(Participation $participation): static
    {
        if ($this->participations->removeElement($participation)) {
            // set the owning side to null (unless already changed)
            if ($participation->getGame() === $this) {
                $participation->setGame(null);
            }
        }

        return $this;
    }
}
