<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;
use Symfony\Component\PasswordHasher\Hasher\PasswordHasherFactory;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250923011800 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add admin user to table.';
    }

    public function up(Schema $schema): void
    {
        $factory = new PasswordHasherFactory([
            'common' => ['algorithm' => 'auto'],
        ]);

        $this->connection->insert('user', [
            'id' => 1,
            'username' => 'admin',
            'password' => $factory->getPasswordHasher('common')->hash($_ENV['ADMIN_PASSWORD'] ?? 'password'),
            'roles' => json_encode(['ROLE_USER', 'ROLE_ADMIN']),
        ]);
    }

    public function down(Schema $schema): void
    {
        $this->addSql('TRUNCATE TABLE user');
    }
}
