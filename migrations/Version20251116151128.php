<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251116151128 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Updated visit entity table to reflect ERD.';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE visit ADD creation_date DATETIME NOT NULL, CHANGE date visit_date DATETIME NOT NULL, CHANGE visit_status reason VARCHAR(255) NOT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE visit ADD date DATETIME NOT NULL, DROP visit_date, DROP creation_date, CHANGE reason visit_status VARCHAR(255) NOT NULL');
    }
}
