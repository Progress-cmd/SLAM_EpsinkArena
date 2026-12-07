<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/** Un camp dans un match : une inscription et son résultat (une seule fois par match). */
#[ORM\Entity]
#[ORM\UniqueConstraint(name: 'uniq_versus_match_registration', columns: ['match_id', 'registration_id'])]
class Versus
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(name: 'match_id', nullable: false)]
    private GameMatch $match;

    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Registration $registration;

    #[ORM\Column(nullable: true)]
    private ?float $result = null;

    public function __construct(GameMatch $match, Registration $registration)
    {
        $this->match = $match;
        $this->registration = $registration;
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getMatch(): GameMatch
    {
        return $this->match;
    }

    public function getRegistration(): Registration
    {
        return $this->registration;
    }

    public function getResult(): ?float
    {
        return $this->result;
    }

    public function setResult(?float $result): static
    {
        $this->result = $result;

        return $this;
    }
}
