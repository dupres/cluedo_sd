<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261204213239 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE collects ADD CONSTRAINT FK_A17AFF6C6ACE3B73 FOREIGN KEY (participation_id) REFERENCES participation (id)');
        $this->addSql('ALTER TABLE collects ADD CONSTRAINT FK_A17AFF6C4ACC9A20 FOREIGN KEY (card_id) REFERENCES card (id)');
        $this->addSql('CREATE INDEX IDX_A17AFF6C6ACE3B73 ON collects (participation_id)');
        $this->addSql('CREATE INDEX IDX_A17AFF6C4ACC9A20 ON collects (card_id)');
        $this->addSql('ALTER TABLE participation ADD CONSTRAINT FK_AB55E24FA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE participation ADD CONSTRAINT FK_AB55E24FE48FD905 FOREIGN KEY (game_id) REFERENCES game (id)');
        $this->addSql('ALTER TABLE participation ADD CONSTRAINT FK_AB55E24F91FAC277 FOREIGN KEY (user_character_id) REFERENCES `character` (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE collects DROP FOREIGN KEY FK_A17AFF6C6ACE3B73');
        $this->addSql('ALTER TABLE collects DROP FOREIGN KEY FK_A17AFF6C4ACC9A20');
        $this->addSql('DROP INDEX IDX_A17AFF6C6ACE3B73 ON collects');
        $this->addSql('DROP INDEX IDX_A17AFF6C4ACC9A20 ON collects');
        $this->addSql('ALTER TABLE participation DROP FOREIGN KEY FK_AB55E24FA76ED395');
        $this->addSql('ALTER TABLE participation DROP FOREIGN KEY FK_AB55E24FE48FD905');
        $this->addSql('ALTER TABLE participation DROP FOREIGN KEY FK_AB55E24F91FAC277');
    }
}
