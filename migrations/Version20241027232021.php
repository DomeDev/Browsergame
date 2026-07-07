<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241027232021 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE character_stats (id INT AUTO_INCREMENT NOT NULL, character_id INT NOT NULL, level INT NOT NULL, experience INT NOT NULL, max_health INT NOT NULL, health INT NOT NULL, max_actionpoints INT NOT NULL, actionpoints INT NOT NULL, max_mana INT NOT NULL, mana INT NOT NULL, strength INT NOT NULL, dexterity INT NOT NULL, constitution INT NOT NULL, intelligence INT NOT NULL, wisdom INT NOT NULL, charisma INT NOT NULL, slash INT NOT NULL, blunt INT NOT NULL, pierce INT NOT NULL, fire INT NOT NULL, frost INT NOT NULL, lightning INT NOT NULL, poison INT NOT NULL, UNIQUE INDEX UNIQ_A98480C881877935 (character_id_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE character_stats ADD CONSTRAINT FK_A98480C881877935 FOREIGN KEY (character_id_id) REFERENCES `character` (id)');
        $this->addSql('ALTER TABLE `character` DROP level, DROP experience, DROP max_health, DROP health, DROP max_actionpoints, DROP actionpoints, DROP max_mana, DROP mana');
    }

    public function down(Schema $schema): void
    {

        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE character_stats DROP FOREIGN KEY FK_A98480C881877935');
        $this->addSql('DROP TABLE character_stats');
        $this->addSql('ALTER TABLE `character` ADD level INT NOT NULL, ADD experience INT NOT NULL, ADD max_health INT NOT NULL, ADD health INT NOT NULL, ADD max_actionpoints INT NOT NULL, ADD actionpoints INT NOT NULL, ADD max_mana INT NOT NULL, ADD mana INT NOT NULL');
    }
}
