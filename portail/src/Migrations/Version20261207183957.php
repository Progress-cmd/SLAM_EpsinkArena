<?php

declare(strict_types=1);

namespace App\Migrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261207183957 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Crée le schéma initial à partir du MPD (comptes, jeux, tournois, équipes, inscriptions, matchs)';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE account (id INT AUTO_INCREMENT NOT NULL, firstname VARCHAR(50) NOT NULL, lastname VARCHAR(50) NOT NULL, mail VARCHAR(255) NOT NULL, password_hash VARCHAR(255) NOT NULL, type VARCHAR(20) NOT NULL, UNIQUE INDEX UNIQ_7D3656A45126AC48 (mail), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE admin (id INT NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE game (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, nb_player_min SMALLINT NOT NULL, nb_player_max SMALLINT NOT NULL, editor VARCHAR(100) NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE game_match (id INT AUTO_INCREMENT NOT NULL, phase ENUM(\'qualification\', \'bracket\') NOT NULL, round SMALLINT NOT NULL, status ENUM(\'scheduled\', \'ongoing\', \'finished\') NOT NULL, date DATETIME NOT NULL, PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE member (is_active TINYINT DEFAULT 1 NOT NULL, added_at DATETIME NOT NULL, player_id INT NOT NULL, team_id INT NOT NULL, INDEX IDX_70E4FA7899E6F5DF (player_id), INDEX IDX_70E4FA78296CD8AE (team_id), PRIMARY KEY (player_id, team_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE player (pseudo VARCHAR(50) NOT NULL, is_banned TINYINT DEFAULT 0 NOT NULL, id INT NOT NULL, UNIQUE INDEX UNIQ_98197A6586CC499D (pseudo), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE registration (id INT AUTO_INCREMENT NOT NULL, status ENUM(\'pending\', \'accepted\', \'refused\', \'withdrawn\') NOT NULL, created_at DATETIME NOT NULL, validated_at DATETIME DEFAULT NULL, seed SMALLINT DEFAULT NULL, tournament_id INT NOT NULL, team_id INT NOT NULL, UNIQUE INDEX uniq_registration_tournament_team (tournament_id, team_id), INDEX IDX_62A8A7A733D1A3E7 (tournament_id), INDEX IDX_62A8A7A7296CD8AE (team_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE team (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, tag VARCHAR(10) NOT NULL, created_at DATETIME NOT NULL, captain_id INT NOT NULL, INDEX IDX_C4E0A61F3346729B (captain_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE tournament (id INT AUTO_INCREMENT NOT NULL, name VARCHAR(100) NOT NULL, date_start DATE NOT NULL, date_end DATE NOT NULL, status ENUM(\'draft\', \'registration\', \'closed\', \'ongoing\', \'finished\', \'cancelled\') NOT NULL, nb_team_min SMALLINT NOT NULL, nb_team_max SMALLINT NOT NULL, team_format SMALLINT NOT NULL, game_id INT NOT NULL, INDEX IDX_BD5FB8D9E48FD905 (game_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE versus (id INT AUTO_INCREMENT NOT NULL, result DOUBLE PRECISION DEFAULT NULL, match_id INT NOT NULL, registration_id INT NOT NULL, UNIQUE INDEX uniq_versus_match_registration (match_id, registration_id), INDEX IDX_31AEA4692ABEACD6 (match_id), INDEX IDX_31AEA469833D8F43 (registration_id), PRIMARY KEY (id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE versus_player (versus_id INT NOT NULL, player_id INT NOT NULL, INDEX IDX_7A09791BDA42C2AC (versus_id), INDEX IDX_7A09791B99E6F5DF (player_id), PRIMARY KEY (versus_id, player_id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE messenger_messages (id BIGINT AUTO_INCREMENT NOT NULL, body LONGTEXT NOT NULL, headers LONGTEXT NOT NULL, queue_name VARCHAR(190) NOT NULL, created_at DATETIME NOT NULL, available_at DATETIME NOT NULL, delivered_at DATETIME DEFAULT NULL, INDEX IDX_75EA56E0FB7336F0E3BD61CE16BA31DBBF396750 (queue_name, available_at, delivered_at, id), PRIMARY KEY (id))');
        $this->addSql('ALTER TABLE admin ADD CONSTRAINT FK_880E0D76BF396750 FOREIGN KEY (id) REFERENCES account (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE member ADD CONSTRAINT FK_70E4FA7899E6F5DF FOREIGN KEY (player_id) REFERENCES player (id)');
        $this->addSql('ALTER TABLE member ADD CONSTRAINT FK_70E4FA78296CD8AE FOREIGN KEY (team_id) REFERENCES team (id)');
        $this->addSql('ALTER TABLE player ADD CONSTRAINT FK_98197A65BF396750 FOREIGN KEY (id) REFERENCES account (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A733D1A3E7 FOREIGN KEY (tournament_id) REFERENCES tournament (id)');
        $this->addSql('ALTER TABLE registration ADD CONSTRAINT FK_62A8A7A7296CD8AE FOREIGN KEY (team_id) REFERENCES team (id)');
        $this->addSql('ALTER TABLE team ADD CONSTRAINT FK_C4E0A61F3346729B FOREIGN KEY (captain_id) REFERENCES player (id)');
        $this->addSql('ALTER TABLE tournament ADD CONSTRAINT FK_BD5FB8D9E48FD905 FOREIGN KEY (game_id) REFERENCES game (id)');
        $this->addSql('ALTER TABLE versus ADD CONSTRAINT FK_31AEA4692ABEACD6 FOREIGN KEY (match_id) REFERENCES game_match (id)');
        $this->addSql('ALTER TABLE versus ADD CONSTRAINT FK_31AEA469833D8F43 FOREIGN KEY (registration_id) REFERENCES registration (id)');
        $this->addSql('ALTER TABLE versus_player ADD CONSTRAINT FK_7A09791BDA42C2AC FOREIGN KEY (versus_id) REFERENCES versus (id)');
        $this->addSql('ALTER TABLE versus_player ADD CONSTRAINT FK_7A09791B99E6F5DF FOREIGN KEY (player_id) REFERENCES player (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE admin DROP FOREIGN KEY FK_880E0D76BF396750');
        $this->addSql('ALTER TABLE member DROP FOREIGN KEY FK_70E4FA7899E6F5DF');
        $this->addSql('ALTER TABLE member DROP FOREIGN KEY FK_70E4FA78296CD8AE');
        $this->addSql('ALTER TABLE player DROP FOREIGN KEY FK_98197A65BF396750');
        $this->addSql('ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A733D1A3E7');
        $this->addSql('ALTER TABLE registration DROP FOREIGN KEY FK_62A8A7A7296CD8AE');
        $this->addSql('ALTER TABLE team DROP FOREIGN KEY FK_C4E0A61F3346729B');
        $this->addSql('ALTER TABLE tournament DROP FOREIGN KEY FK_BD5FB8D9E48FD905');
        $this->addSql('ALTER TABLE versus DROP FOREIGN KEY FK_31AEA4692ABEACD6');
        $this->addSql('ALTER TABLE versus DROP FOREIGN KEY FK_31AEA469833D8F43');
        $this->addSql('ALTER TABLE versus_player DROP FOREIGN KEY FK_7A09791BDA42C2AC');
        $this->addSql('ALTER TABLE versus_player DROP FOREIGN KEY FK_7A09791B99E6F5DF');
        $this->addSql('DROP TABLE account');
        $this->addSql('DROP TABLE admin');
        $this->addSql('DROP TABLE game');
        $this->addSql('DROP TABLE game_match');
        $this->addSql('DROP TABLE member');
        $this->addSql('DROP TABLE player');
        $this->addSql('DROP TABLE registration');
        $this->addSql('DROP TABLE team');
        $this->addSql('DROP TABLE tournament');
        $this->addSql('DROP TABLE versus');
        $this->addSql('DROP TABLE versus_player');
        $this->addSql('DROP TABLE messenger_messages');
    }
}
