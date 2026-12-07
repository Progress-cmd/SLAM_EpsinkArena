<?php

namespace App\Entity;

use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity]
class Game
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $name = null;

    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $nbPlayerMin = null;

    #[ORM\Column(type: Types::SMALLINT)]
    private ?int $nbPlayerMax = null;

    #[ORM\Column(length: 100)]
    private ?string $editor = null;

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

    public function getNbPlayerMin(): ?int
    {
        return $this->nbPlayerMin;
    }

    public function setNbPlayerMin(int $nbPlayerMin): static
    {
        $this->nbPlayerMin = $nbPlayerMin;

        return $this;
    }

    public function getNbPlayerMax(): ?int
    {
        return $this->nbPlayerMax;
    }

    public function setNbPlayerMax(int $nbPlayerMax): static
    {
        $this->nbPlayerMax = $nbPlayerMax;

        return $this;
    }

    public function getEditor(): ?string
    {
        return $this->editor;
    }

    public function setEditor(string $editor): static
    {
        $this->editor = $editor;

        return $this;
    }
}
