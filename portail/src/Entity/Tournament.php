<?php

namespace App\Entity;

use App\Enum\TournamentStatus;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Tournament
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private ?Game $game = null;

    #[ORM\Column(length: 100)]
    private ?string $name = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dateStart = null;

    #[ORM\Column(type: Types::DATE_IMMUTABLE)]
    private ?\DateTimeImmutable $dateEnd = null;

    #[ORM\Column(type: Types::ENUM, enumType: TournamentStatus::class)]
    private TournamentStatus $status = TournamentStatus::Draft;

    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $nbTeamMin = null;

    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $nbTeamMax = null;

    /** Nombre de joueurs par équipe (ex. 5 pour du 5v5). */
    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $teamFormat = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getGame(): ?Game
    {
        return $this->game;
    }

    public function setGame(Game $game): static
    {
        $this->game = $game;

        return $this;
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

    public function getDateStart(): ?\DateTimeImmutable
    {
        return $this->dateStart;
    }

    public function setDateStart(\DateTimeImmutable $dateStart): static
    {
        $this->dateStart = $dateStart;

        return $this;
    }

    public function getDateEnd(): ?\DateTimeImmutable
    {
        return $this->dateEnd;
    }

    public function setDateEnd(\DateTimeImmutable $dateEnd): static
    {
        $this->dateEnd = $dateEnd;

        return $this;
    }

    public function getStatus(): TournamentStatus
    {
        return $this->status;
    }

    public function setStatus(TournamentStatus $status): static
    {
        $this->status = $status;

        return $this;
    }

    public function getNbTeamMin(): ?int
    {
        return $this->nbTeamMin;
    }

    public function setNbTeamMin(int $nbTeamMin): static
    {
        $this->nbTeamMin = $nbTeamMin;

        return $this;
    }

    public function getNbTeamMax(): ?int
    {
        return $this->nbTeamMax;
    }

    public function setNbTeamMax(int $nbTeamMax): static
    {
        $this->nbTeamMax = $nbTeamMax;

        return $this;
    }

    public function getTeamFormat(): ?int
    {
        return $this->teamFormat;
    }

    public function setTeamFormat(int $teamFormat): static
    {
        $this->teamFormat = $teamFormat;

        return $this;
    }
}
