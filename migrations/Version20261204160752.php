<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261204160752 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE participation ADD user_character_id INT NOT NULL, DROP character_id');
        $this->addSql('ALTER TABLE participation ADD CONSTRAINT FK_AB55E24FA76ED395 FOREIGN KEY (user_id) REFERENCES `user` (id)');
        $this->addSql('ALTER TABLE participation ADD CONSTRAINT FK_AB55E24FE48FD905 FOREIGN KEY (game_id) REFERENCES game (id)');
        $this->addSql('ALTER TABLE participation ADD CONSTRAINT FK_AB55E24F91FAC277 FOREIGN KEY (user_character_id) REFERENCES `character` (id)');
        $this->addSql('CREATE INDEX IDX_AB55E24FA76ED395 ON participation (user_id)');
        $this->addSql('CREATE INDEX IDX_AB55E24FE48FD905 ON participation (game_id)');
        $this->addSql('CREATE INDEX IDX_AB55E24F91FAC277 ON participation (user_character_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE participation DROP FOREIGN KEY FK_AB55E24FA76ED395');
        $this->addSql('ALTER TABLE participation DROP FOREIGN KEY FK_AB55E24FE48FD905');
        $this->addSql('ALTER TABLE participation DROP FOREIGN KEY FK_AB55E24F91FAC277');
        $this->addSql('DROP INDEX IDX_AB55E24FA76ED395 ON participation');
        $this->addSql('DROP INDEX IDX_AB55E24FE48FD905 ON participation');
        $this->addSql('DROP INDEX IDX_AB55E24F91FAC277 ON participation');
        $this->addSql('ALTER TABLE participation ADD character_id INT DEFAULT NULL, DROP user_character_id');
    }
}
