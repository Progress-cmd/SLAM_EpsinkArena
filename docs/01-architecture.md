# Infrastructure
```mermaid
swimlane-beta TB
    subgraph  
        EJeu[[Jeu]]
    end
    subgraph Client Lourd
        JBdd[(mariadb)]
        JApi[Java api]
        JFront[Java front]
        JBack[Java back]
    end
    subgraph Serveur
        SBdd[(mariadb)]
        SBack[Symfony]
        SFront[Vue.js]
    end
    subgraph  
        EInterface[[Interface]]
    end

    EJeu <--> JApi
    JApi <--> JBdd
    JBdd <--> JBack
    JBdd <--> JFront
    SBdd <--> SBack
    SBack --> SFront
    SFront <--> EInterface
```
# Modèle Conceptuel de Données
```mermaid
classDiagram
    class Game {
        int id PK
        String name
        int nb_player_min
        int nb_player_max
        String editor
    }
    class Tournament {
        int id PK
        String name
        Date date_start
        Date date_end
        TournamentStatus status
        int nb_team_min
        int nb_team_max
        int team_format
    }
    class Registration {
        int id PK
        RegistrationStatus status
        DateTime created_at
        DateTime validated_at
        int seed
    }
    class Team {
        int id PK
        String name
        String tag
        DateTime created_at
    }
    class Account {
        int id PK
        String firstname
        String lastname
        String mail
        String password_hash
    }
    class Player {
        String pseudo
        bool is_banned
    }
    class Admin
    class Member {
        bool is_active
        DateTime added_at
    }
    class Match {
        int id PK
        MatchPhase phase
        int round
        MatchStatus status
        DateTime date
    }
    class Versus {
        float result
    }
    class TournamentStatus {
        <<enumeration>>
        draft
        registration
        closed
        ongoing
        finished
        cancelled
    }
    class RegistrationStatus {
        <<enumeration>>
        pending
        accepted
        refused
        withdrawn
    }
    class MatchPhase {
        <<enumeration>>
        qualification
        bracket
    }
    class MatchStatus {
        <<enumeration>>
        scheduled
        ongoing
        finished
    }

    Game "1"--"0..*" Tournament
    Tournament "1"--"0..*" Registration
    Registration "0..*"--"1" Team
    Team "0..*"--"1" Player : captain
    Player "1"--"0..*" Member
    Member "0..*"--"1" Team
    Match "1"--"2" Versus
    Versus "0..*"--"1" Registration
    Versus "0..*"--"1..*" Player
    Player --|> Account
    Admin --|> Account
```
