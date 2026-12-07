<?php

namespace App\DataFixtures;

use App\Entity\Admin;
use App\Entity\Game;
use App\Entity\GameMatch;
use App\Entity\Member;
use App\Entity\Player;
use App\Entity\Registration;
use App\Entity\Team;
use App\Entity\Tournament;
use App\Entity\Versus;
use App\Entity\VersusPlayer;
use App\Enum\MatchPhase;
use App\Enum\MatchStatus;
use App\Enum\RegistrationStatus;
use App\Enum\TournamentStatus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Faker\Factory;
use Faker\Generator;

/**
 * Données de développement. Chargement : php bin/console doctrine:fixtures:load
 *
 * Règles respectées :
 * - le capitaine est membre actif de son équipe ;
 * - team_format est compris entre nb_player_min et nb_player_max du jeu ;
 * - une équipe ne s'inscrit qu'une fois par tournoi et a au moins team_format membres actifs ;
 * - un match oppose 2 inscriptions acceptées du même tournoi ;
 * - les joueurs alignés sont membres actifs de l'équipe, chacun dans un seul camp ;
 * - le gagnant d'un match a le meilleur score et passe au tour suivant ;
 * - les dates se suivent : équipe < membres < inscription < validation < tournoi < matchs.
 *
 * Les dates sont relatives au jour du chargement, pour que les statuts restent vrais.
 * Mot de passe de tous les comptes : "password".
 */
class AppFixtures extends Fixture
{
    private const PASSWORD = 'password';

    /** Ordre des seeds dans un tableau de 8 : 1 contre 8, 4 contre 5, 2 contre 7, 3 contre 6. */
    private const BRACKET_ORDER = [1, 8, 4, 5, 2, 7, 3, 6];

    private ObjectManager $manager;
    private Generator $faker;
    private string $passwordHash;
    private \DateTimeImmutable $today;

    /** @var array<string, list<Player>> membres actifs de chaque équipe, capitaine en premier */
    private array $rosters = [];

    public function load(ObjectManager $manager): void
    {
        $this->manager = $manager;
        $this->faker = Factory::create('fr_FR');
        $this->faker->seed(2026);
        // Un seul hachage pour tous les comptes : bcrypt est lent exprès.
        $this->passwordHash = password_hash(self::PASSWORD, PASSWORD_BCRYPT);
        $this->today = new \DateTimeImmutable('today');

        $this->createAdmins();
        $games = $this->createGames();

        $this->createFinishedTournament($games['lol']);
        $this->createOngoingTournament($games['rl']);
        $this->createRegistrationTournament($games['cs']);
        $this->createDraftTournament($games['valorant']);
        $this->createCancelledTournament($games['rl']);

        // Joueurs sans équipe, dont un banni.
        for ($i = 0; $i < 3; ++$i) {
            $this->createPlayer();
        }
        $this->createPlayer()->setIsBanned(true);

        $manager->flush();
    }

    private function createAdmins(): void
    {
        foreach ([['Camille', 'Martin', 'admin@epsinkarena.test'], ['Hugo', 'Bernard', 'orga@epsinkarena.test']] as [$firstname, $lastname, $mail]) {
            $admin = (new Admin())
                ->setFirstname($firstname)
                ->setLastname($lastname)
                ->setMail($mail)
                ->setPasswordHash($this->passwordHash);
            $this->manager->persist($admin);
        }
    }

    /** @return array<string, Game> */
    private function createGames(): array
    {
        $data = [
            'lol' => ['League of Legends', 'Riot Games', 5, 5],
            'cs' => ['Counter-Strike 2', 'Valve', 5, 5],
            'valorant' => ['Valorant', 'Riot Games', 5, 5],
            'rl' => ['Rocket League', 'Psyonix', 1, 3],
        ];

        $games = [];
        foreach ($data as $key => [$name, $editor, $min, $max]) {
            $games[$key] = (new Game())
                ->setName($name)
                ->setEditor($editor)
                ->setNbPlayerMin($min)
                ->setNbPlayerMax($max);
            $this->manager->persist($games[$key]);
        }

        return $games;
    }

    /** Tournoi terminé : 8 équipes, tableau complet joué (quarts, demies, finale). */
    private function createFinishedTournament(Game $lol): void
    {
        $start = $this->today->modify('-21 days');
        $tournament = $this->createTournament($lol, 'Epsink Winter Cup', TournamentStatus::Finished, $start, $start->modify('+2 days'), 4, 8, 5);

        $teams = [
            ['Lumen Rift', 'LUM'], ['Nova Drakes', 'NOVA'], ['Iron Wolves', 'IRW'], ['Pixel Paladins', 'PXP'],
            ['Night Owls', 'OWL'], ['Red Comets', 'RCM'], ['Solar Flux', 'SFX'], ['Echo Vanguard', 'ECV'],
        ];
        $registrations = [];
        foreach ($teams as $i => [$name, $tag]) {
            // 6 membres : 5 titulaires + 1 remplaçant. Iron Wolves a aussi un ancien membre.
            $team = $this->createTeam($name, $tag, 6, $this->today->modify('-150 days')->modify("+$i days"), 'Iron Wolves' === $name ? 1 : 0);
            $registrations[] = $this->createRegistration($tournament, $team, RegistrationStatus::Accepted, $start->modify('-50 days')->modify("+$i days"), $i + 1);
        }

        // Compte connu pour se connecter en joueur : capitaine de Lumen Rift.
        $this->rosters['Lumen Rift'][0]->setMail('joueur@epsinkarena.test');

        $this->playBracket(
            $registrations,
            fn (int $round, int $i) => $start->modify('+'.($round - 1).' days')->setTime(14, 0)->modify('+'.(90 * $i).' minutes'),
            7,
            false,
            $this->bestOfThree(...),
        );
    }

    /** Tournoi en cours : quarts joués, une demie jouée, l'autre en cours, finale pas encore créée. */
    private function createOngoingTournament(Game $rl): void
    {
        $start = $this->today->modify('-1 day');
        $tournament = $this->createTournament($rl, 'Rocket Arena 2v2', TournamentStatus::Ongoing, $start, $start->modify('+6 days'), 4, 16, 2);

        $teams = [
            ['Turbo Ducks', 'TDK'], ['Boost Brigade', 'BST'], ['Aerial Aces', 'ACE'], ['Kickoff Kings', 'KKG'],
            ['Nitro Foxes', 'NFX'], ['Demo Squad', 'DMO'], ['Flip Reset', 'FLR'], ['Ceiling Shots', 'CSH'],
        ];
        $registrations = [];
        foreach ($teams as $i => [$name, $tag]) {
            $team = $this->createTeam($name, $tag, 3, $this->today->modify('-90 days')->modify("+$i days"));
            $registrations[] = $this->createRegistration($tournament, $team, RegistrationStatus::Accepted, $start->modify('-30 days')->modify("+$i days"), $i + 1);
        }

        $now = new \DateTimeImmutable();
        $this->playBracket(
            $registrations,
            // Quarts hier ; demies aujourd'hui, la seconde a commencé il y a 30 min.
            fn (int $round, int $i) => 1 === $round
                ? $start->setTime(14, 0)->modify('+'.(90 * $i).' minutes')
                : $now->modify('-2 hours')->modify('+'.(90 * $i).' minutes'),
            5,
            true,
            $this->goals(...),
        );
    }

    /** Inscriptions ouvertes : pas de seed ni de match, inscriptions dans tous les statuts. */
    private function createRegistrationTournament(Game $cs): void
    {
        $start = $this->today->modify('+40 days');
        $tournament = $this->createTournament($cs, 'CS2 Open Hiver', TournamentStatus::Registration, $start, $start->modify('+1 day'), 4, 16, 5);

        $teams = [
            ['Smoke Criminals', 'SMK', RegistrationStatus::Accepted],
            ['Eco Round', 'ECO', RegistrationStatus::Accepted],
            ['Clutch Factory', 'CLF', RegistrationStatus::Accepted],
            ['Headshot Union', 'HSU', RegistrationStatus::Pending],
            ['Bomb Planters', 'BMB', RegistrationStatus::Refused],
            ['Spray Control', 'SPC', RegistrationStatus::Withdrawn],
        ];
        foreach ($teams as $i => [$name, $tag, $status]) {
            $team = $this->createTeam($name, $tag, 5, $this->today->modify('-60 days')->modify("+$i days"));
            $this->createRegistration($tournament, $team, $status, $this->today->modify('-12 days')->modify('+'.(2 * $i).' days'));
        }
    }

    private function createDraftTournament(Game $valorant): void
    {
        $start = $this->today->modify('+120 days');
        $this->createTournament($valorant, 'Valorant Spring Clash', TournamentStatus::Draft, $start, $start->modify('+1 day'), 8, 16, 5);
    }

    private function createCancelledTournament(Game $rl): void
    {
        $start = $this->today->modify('+10 days');
        $this->createTournament($rl, 'Rocket League 1v1 Showdown', TournamentStatus::Cancelled, $start, $start, 8, 32, 1);
    }

    private function createTournament(Game $game, string $name, TournamentStatus $status, \DateTimeImmutable $start, \DateTimeImmutable $end, int $nbTeamMin, int $nbTeamMax, int $teamFormat): Tournament
    {
        $tournament = (new Tournament())
            ->setGame($game)
            ->setName($name)
            ->setStatus($status)
            ->setDateStart($start)
            ->setDateEnd($end)
            ->setNbTeamMin($nbTeamMin)
            ->setNbTeamMax($nbTeamMax)
            ->setTeamFormat($teamFormat);
        $this->manager->persist($tournament);

        return $tournament;
    }

    private function createPlayer(): Player
    {
        $player = (new Player())
            ->setFirstname($this->faker->firstName())
            ->setLastname($this->faker->lastName())
            ->setMail($this->faker->unique()->safeEmail())
            ->setPasswordHash($this->passwordHash)
            ->setPseudo($this->faker->unique()->userName());
        $this->manager->persist($player);

        return $player;
    }

    /** Crée une équipe, ses membres actifs (le premier est capitaine) et d'éventuels anciens membres. */
    private function createTeam(string $name, string $tag, int $size, \DateTimeImmutable $createdAt, int $formerMembers = 0): Team
    {
        $players = [];
        for ($i = 0; $i < $size; ++$i) {
            $players[] = $this->createPlayer();
        }

        $team = (new Team())
            ->setName($name)
            ->setTag($tag)
            ->setCaptain($players[0])
            ->setCreatedAt($createdAt);
        $this->manager->persist($team);

        foreach ($players as $i => $player) {
            $member = (new Member($player, $team))->setAddedAt($createdAt->modify("+$i days"));
            $this->manager->persist($member);
        }
        for ($i = 0; $i < $formerMembers; ++$i) {
            $member = (new Member($this->createPlayer(), $team))
                ->setAddedAt($createdAt)
                ->setIsActive(false);
            $this->manager->persist($member);
        }

        $this->rosters[$name] = $players;

        return $team;
    }

    /** Les inscriptions acceptées, refusées ou retirées ont été traitées 2 jours après leur création. */
    private function createRegistration(Tournament $tournament, Team $team, RegistrationStatus $status, \DateTimeImmutable $createdAt, ?int $seed = null): Registration
    {
        $registration = (new Registration())
            ->setTournament($tournament)
            ->setTeam($team)
            ->setStatus($status)
            ->setCreatedAt($createdAt)
            ->setSeed($seed);
        if (RegistrationStatus::Pending !== $status) {
            $registration->setValidatedAt($createdAt->modify('+2 days'));
        }
        $this->manager->persist($registration);

        return $registration;
    }

    /**
     * Joue un tableau à élimination directe.
     *
     * @param list<Registration>                       $registrations   inscriptions acceptées, triées par seed (1 en premier)
     * @param callable(int $round, int $i): \DateTimeImmutable $dateOf  date du i-ème match du tour
     * @param int                                      $finishedMatches nombre de matchs déjà terminés
     * @param bool                                     $withOngoing     le match suivant est en cours
     * @param callable(): array{float, float}          $score           [score gagnant, score perdant]
     */
    private function playBracket(array $registrations, callable $dateOf, int $finishedMatches, bool $withOngoing, callable $score): void
    {
        $alive = array_map(fn (int $seed) => $registrations[$seed - 1], self::BRACKET_ORDER);
        $played = 0;

        for ($round = 1; count($alive) > 1; ++$round) {
            $winners = [];
            foreach (array_chunk($alive, 2) as $i => [$a, $b]) {
                $date = $dateOf($round, $i);

                if ($played < $finishedMatches) {
                    // La meilleure tête de série gagne 7 fois sur 10.
                    $favoriteWins = $this->faker->boolean(70);
                    [$winner, $loser] = ($a->getSeed() < $b->getSeed()) === $favoriteWins ? [$a, $b] : [$b, $a];
                    [$winnerScore, $loserScore] = $score();
                    $this->createMatch($winner, $loser, $round, $date, MatchStatus::Finished, $winnerScore, $loserScore);
                    $winners[] = $winner;
                } elseif ($played === $finishedMatches && $withOngoing) {
                    $this->createMatch($a, $b, $round, $date, MatchStatus::Ongoing, 1, 1);
                    $winners[] = null;
                } else {
                    $this->createMatch($a, $b, $round, $date, MatchStatus::Scheduled, null, null);
                    $winners[] = null;
                }
                ++$played;
            }

            // Le tour suivant n'existe que lorsque tous les vainqueurs sont connus.
            if (in_array(null, $winners, true)) {
                return;
            }
            $alive = $winners;
        }
    }

    private function createMatch(Registration $a, Registration $b, int $round, \DateTimeImmutable $date, MatchStatus $status, ?float $scoreA, ?float $scoreB): void
    {
        $match = (new GameMatch())
            ->setPhase(MatchPhase::Bracket)
            ->setRound($round)
            ->setStatus($status)
            ->setDate($date);
        $this->manager->persist($match);

        foreach ([[$a, $scoreA], [$b, $scoreB]] as [$registration, $result]) {
            $versus = (new Versus($match, $registration))->setResult($result);
            $this->manager->persist($versus);

            // Les team_format premiers membres actifs jouent (le remplaçant reste sur le banc).
            $lineup = array_slice($this->rosters[$registration->getTeam()->getName()], 0, $registration->getTournament()->getTeamFormat());
            foreach ($lineup as $player) {
                $this->manager->persist(new VersusPlayer($versus, $player));
            }
        }
    }

    /** Score d'un BO3 : 2-0 ou 2-1. */
    private function bestOfThree(): array
    {
        return [2, $this->faker->numberBetween(0, 1)];
    }

    /** Score en buts : le perdant marque moins que le gagnant. */
    private function goals(): array
    {
        $winner = $this->faker->numberBetween(1, 5);

        return [$winner, $this->faker->numberBetween(0, $winner - 1)];
    }
}
