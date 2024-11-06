<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241106153209 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE sortie_participant (sortie_id INT NOT NULL, participant_id INT NOT NULL, INDEX IDX_E6D4CDADCC72D953 (sortie_id), INDEX IDX_E6D4CDAD9D1C3019 (participant_id), PRIMARY KEY(sortie_id, participant_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE sortie_participant ADD CONSTRAINT FK_E6D4CDADCC72D953 FOREIGN KEY (sortie_id) REFERENCES sortie (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE sortie_participant ADD CONSTRAINT FK_E6D4CDAD9D1C3019 FOREIGN KEY (participant_id) REFERENCES participant (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE sortie CHANGE campus_id campus_id INT DEFAULT NULL, CHANGE lieu_id lieu_id INT DEFAULT NULL, CHANGE date_heure_debut date_heure_debut DATETIME DEFAULT NULL, CHANGE duree duree INT DEFAULT NULL, CHANGE date_limite_inscription date_limite_inscription DATETIME DEFAULT NULL, CHANGE nb_inscription_max nb_inscription_max INT DEFAULT NULL, CHANGE infos_sortie infos_sortie LONGTEXT DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE sortie_participant DROP FOREIGN KEY FK_E6D4CDADCC72D953');
        $this->addSql('ALTER TABLE sortie_participant DROP FOREIGN KEY FK_E6D4CDAD9D1C3019');
        $this->addSql('DROP TABLE sortie_participant');
        $this->addSql('ALTER TABLE sortie CHANGE campus_id campus_id INT NOT NULL, CHANGE lieu_id lieu_id INT NOT NULL, CHANGE date_heure_debut date_heure_debut DATETIME NOT NULL, CHANGE duree duree INT NOT NULL, CHANGE date_limite_inscription date_limite_inscription DATETIME NOT NULL, CHANGE nb_inscription_max nb_inscription_max INT NOT NULL, CHANGE infos_sortie infos_sortie LONGTEXT NOT NULL');
    }
}
