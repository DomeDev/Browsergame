<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20241027155302 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `character` ADD level INT NOT NULL, ADD experience INT NOT NULL, ADD max_health INT NOT NULL, ADD health INT NOT NULL, ADD money INT NOT NULL, ADD max_actionpoints INT NOT NULL, ADD actionpoints INT NOT NULL, ADD max_mana INT NOT NULL, ADD mana INT NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE `character` DROP level, DROP experience, DROP max_health, DROP health, DROP money, DROP max_actionpoints, DROP actionpoints, DROP max_mana, DROP mana');
    }
}
