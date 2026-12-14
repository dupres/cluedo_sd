<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261214133232 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE character_character_power ADD CONSTRAINT FK_1E64DFFD1136BE75 FOREIGN KEY (character_id) REFERENCES `character` (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE character_character_power ADD CONSTRAINT FK_1E64DFFDF34E2A15 FOREIGN KEY (character_power_id) REFERENCES character_power (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE character_power ADD code VARCHAR(50) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE character_character_power DROP FOREIGN KEY FK_1E64DFFD1136BE75');
        $this->addSql('ALTER TABLE character_character_power DROP FOREIGN KEY FK_1E64DFFDF34E2A15');
        $this->addSql('ALTER TABLE character_power DROP code');
    }
}
