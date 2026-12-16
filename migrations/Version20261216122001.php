<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261216122001 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        $this->addSql('ALTER TABLE event ADD capacity INT DEFAULT NULL');
        $this->addSql('ALTER TABLE event ADD images JSON DEFAULT NULL');
        $this->addSql("UPDATE event SET images = IF(image IS NULL, '[]', JSON_ARRAY(image))");
        $this->addSql('ALTER TABLE event MODIFY images JSON NOT NULL');
        $this->addSql('ALTER TABLE event DROP image');
        $this->addSql('UPDATE event SET capacity = nb_places WHERE capacity IS NULL');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE event ADD image VARCHAR(255) DEFAULT NULL');
        $this->addSql("UPDATE event SET image = JSON_UNQUOTE(JSON_EXTRACT(images, '$[0]'))");
        $this->addSql('ALTER TABLE event DROP images');
    }
}
