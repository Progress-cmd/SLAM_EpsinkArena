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
# Modèle Physique de Données (MariaDB)
```mermaid
erDiagram
    account {
        int id PK "AUTO_INCREMENT"
        varchar(50) firstname
        varchar(50) lastname
        varchar(255) mail UK
        varchar(255) password_hash
        varchar(20) type "player ou admin"
    }
    player {
        int id PK, FK "vers account"
        varchar(50) pseudo UK
        boolean is_banned "DEFAULT 0"
    }
    admin {
        int id PK, FK "vers account"
    }
    game {
        int id PK "AUTO_INCREMENT"
        varchar(100) name
        smallint nb_player_min
        smallint nb_player_max
        varchar(100) editor
    }
    tournament {
        int id PK "AUTO_INCREMENT"
        int game_id FK
        varchar(100) name
        date date_start
        date date_end
        enum status "draft, registration, closed, ongoing, finished, cancelled"
        smallint nb_team_min
        smallint nb_team_max
        smallint team_format
    }
    team {
        int id PK "AUTO_INCREMENT"
        int captain_id FK "vers player"
        varchar(100) name
        varchar(10) tag
        datetime created_at
    }
    member {
        int player_id PK, FK
        int team_id PK, FK
        boolean is_active "DEFAULT 1"
        datetime added_at
    }
    registration {
        int id PK "AUTO_INCREMENT"
        int tournament_id FK "UNIQUE avec team_id"
        int team_id FK
        enum status "pending, accepted, refused, withdrawn"
        datetime created_at
        datetime validated_at "NULL"
        smallint seed "NULL"
    }
    game_match {
        int id PK "AUTO_INCREMENT"
        enum phase "qualification, bracket"
        smallint round "1 = premier tour"
        enum status "scheduled, ongoing, finished"
        datetime date
    }
    versus {
        int id PK "AUTO_INCREMENT"
        int match_id FK "UNIQUE avec registration_id"
        int registration_id FK
        double result "NULL"
    }
    versus_player {
        int versus_id PK, FK
        int player_id PK, FK
    }

    account ||--o| player : "est"
    account ||--o| admin : "est"
    game ||--o{ tournament : "propose"
    tournament ||--o{ registration : "reçoit"
    team ||--o{ registration : "s'inscrit"
    player ||--o{ team : "capitaine"
    player ||--o{ member : "rejoint"
    team ||--o{ member : "regroupe"
    game_match ||--|{ versus : "2 camps"
    registration ||--o{ versus : "joue"
    versus ||--|{ versus_player : "aligne"
    player ||--o{ versus_player : "participe"
```
