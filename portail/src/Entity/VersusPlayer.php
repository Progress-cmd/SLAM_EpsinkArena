<?php

namespace App\Entity;

use Doctrine\ORM\Mapping as ORM;

/** Joueur aligné dans un camp (clé primaire : versus_id + player_id). */
#[ORM\Entity]
class VersusPlayer
{
    #[ORM\Id]
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Versus $versus;

    #[ORM\Id]
    #[ORM\ManyToOne]
    #[ORM\JoinColumn(nullable: false)]
    private Player $player;

    public function __construct(Versus $versus, Player $player)
    {
        $this->versus = $versus;
        $this->player = $player;
    }

    public function getVersus(): Versus
    {
        return $this->versus;
    }

    public function getPlayer(): Player
    {
        return $this->player;
    }
}
