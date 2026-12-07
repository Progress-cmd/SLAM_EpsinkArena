<?php

namespace App\Entity;

use App\Enum\MatchPhase;
use App\Enum\MatchStatus;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

/**
 * Un match. La classe ne peut pas s'appeler "Match" ("match" est un mot réservé
 * en PHP et en MariaDB). Les deux camps sont dans Versus.
 */
#[ORM\Entity]
class GameMatch
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(type: Types::ENUM, enumType: MatchPhase::class)]
    private MatchPhase $phase = MatchPhase::Bracket;

    /** Numéro du tour dans la phase, 1 = premier tour. */
    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $round = null;

    #[ORM\Column(type: Types::ENUM, enumType: MatchStatus::class)]
    private MatchStatus $status = MatchStatus::Scheduled;

    #[ORM\Column(type: Types::DATETIME_IMMUTABLE)]
    private ?\DateTimeImmutable $date = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getPhase(): MatchPhase
    {
        return $this->phase;
    }

    public function setPhase(MatchPhase $phase): static
    {
        $this->phase = $phase;

        return $this;
    }

    public function getRound(): ?int
    {
        return $this->round;
    }

    public function setRound(int $round): static
    {
        $this->round = $round;

        return $this;
    }

    public function getStatus(): MatchStatus
    {
        return $this->status;
    }

    public function setStatus(MatchStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getDate(): ?\DateTimeImmutable
    {
        return $this->date;
    }

    public function setDate(\DateTimeImmutable $date): static
    {
        $this->date = $date;

        return $this;
    }
}
