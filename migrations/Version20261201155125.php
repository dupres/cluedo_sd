<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201155125 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs

        // Changement type de la colonne type de la table card pour utiliser l'enum CardType
        $this->addSql('UPDATE card SET type = \'Monster\' WHERE type = \'Monstre\'');
        $this->addSql('UPDATE card SET type = \'Place\' WHERE type = \'Lieu\'');
        $this->addSql('UPDATE card SET type = \'Suspect\' WHERE type = \'Suspect\'');
        $this->addSql('UPDATE card SET type = \'Item\' WHERE type = \'Objet\'');
        $this->addSql('UPDATE card SET type = \'Destination\' WHERE type = \'Destination\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs

        // Changement type de la colonne type de la table card pour revenir à l'ancien format
        $this->addSql('UPDATE card SET type = \'Monstre\' WHERE type = \'Monster\'');
        $this->addSql('UPDATE card SET type = \'Lieu\' WHERE type = \'Place\'');
        $this->addSql('UPDATE card SET type = \'Suspect\' WHERE type = \'Suspect\'');
        $this->addSql('UPDATE card SET type = \'Objet\' WHERE type = \'Item\'');
        $this->addSql('UPDATE card SET type = \'Destination\' WHERE type = \'Destination\'');
    }
}
