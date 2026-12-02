<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;
use Override;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261202140028 extends AbstractMigration
{

    #[Override]
    public function isTransactional(): bool
    {
        return false;
    }

    const CONVERSION = [["old"=>"Piège","new"=>"trap","id"=>1], ["old"=>"Nourriture","new"=>"food","id"=>2], ["old"=>"Outil","new"=>"tool","id"=>3]];

    public function getDescription(): string
    {
        return 'Conversion of item_type from entity table to enum field';
    }

    public function up(Schema $schema): void
    {
        // Converts old item_type names (french, ucfirst, accents) into new version (english, lower, no accents)
        foreach(self::CONVERSION as $value){
            $this->addSql("UPDATE item_type SET name = '".$value["new"]."' WHERE name = '".$value["old"]."';");
        }
        
        // Add new item_type column in card table with old column values
        $this->addSql("ALTER TABLE `card` ADD `item_type` VARCHAR(50) NULL DEFAULT NULL;");
        $this->addSql("UPDATE `card` c LEFT JOIN `item_type` i ON c.item_type_id = i.id SET c.item_type = i.name;");

        // Add new favorite _item_type column in character table with old column values
        $this->addSql("ALTER TABLE `character` ADD `favorite_item_type` VARCHAR(50) NOT NULL;");
        $this->addSql("UPDATE `character` c LEFT JOIN `item_type` i ON c.favorite_item_type_id = i.id SET c.favorite_item_type = i.name;");

        // Remove old table and columns
        $this->addSql("ALTER TABLE `card` DROP `item_type_id`;");
        $this->addSql("ALTER TABLE `character` DROP `favorite_item_type_id`;");
        $this->addSql("DROP TABLE item_type;");
    }

    public function down(Schema $schema): void
    {
        // Recreate old item_type table
        $this->addSql("CREATE TABLE `item_type` (`id` INT NOT NULL AUTO_INCREMENT , `name` VARCHAR(50) NULL , PRIMARY KEY (`id`));");

        // Populate item_type table using new values, pending conversion into old values
        foreach(self::CONVERSION as $value){
            $this->addSql("INSERT INTO `item_type` (id, name) values (".$value["id"].", '".$value['new']."');");
        }

        // Creating old item_type_id columns in linked tables
        $this->addSql("ALTER TABLE `card` ADD `item_type_id` INT NULL DEFAULT NULL;");
        $this->addSql("ALTER TABLE `character` ADD `favorite_item_type_id` INT NOT NULL;");

        // Creating links between the tables (foreign keys)
        $this->addSql("UPDATE `card` c LEFT JOIN `item_type` i ON c.item_type = i.name SET c.item_type_id = i.id;");
        $this->addSql("UPDATE `character` c LEFT JOIN `item_type` i ON c.favorite_item_type = i.name SET c.favorite_item_type_id = i.id;");

        // Dropping enum columns
        $this->addSql("ALTER TABLE `card` DROP `item_type`;");
        $this->addSql("ALTER TABLE `character` DROP `favorite_item_type`;");

        // Converting item_type table name field from new value to old
        foreach(self::CONVERSION as $value){
            $this->addSql("UPDATE item_type SET name = '".$value["old"]."' WHERE name = '".$value["new"]."';");
        }
    }
}
