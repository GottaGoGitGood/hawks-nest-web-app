<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20251126162748 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add order line item and its relationship to userOrder and Inventory';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE order_line_item (id INT AUTO_INCREMENT NOT NULL, user_order_id INT NOT NULL, inventory_id INT NOT NULL, quantity INT NOT NULL, INDEX IDX_28D1AD3F6D128938 (user_order_id), INDEX IDX_28D1AD3F9EEA759 (inventory_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE order_line_item ADD CONSTRAINT FK_28D1AD3F6D128938 FOREIGN KEY (user_order_id) REFERENCES user_order (id)');
        $this->addSql('ALTER TABLE order_line_item ADD CONSTRAINT FK_28D1AD3F9EEA759 FOREIGN KEY (inventory_id) REFERENCES inventory (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE order_line_item DROP FOREIGN KEY FK_28D1AD3F6D128938');
        $this->addSql('ALTER TABLE order_line_item DROP FOREIGN KEY FK_28D1AD3F9EEA759');
        $this->addSql('DROP TABLE order_line_item');
    }
}
