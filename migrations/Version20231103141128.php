<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20231103141128 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER INDEX idx_81398e097e3c61f9 RENAME TO IDX_DD21E1A07E3C61F9');
        $this->addSql('ALTER TABLE pt_requests ADD customer_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE pt_requests DROP customer');
        $this->addSql('ALTER TABLE pt_requests ADD CONSTRAINT FK_D94B41629395C3F3 FOREIGN KEY (customer_id) REFERENCES pt_customers (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX IDX_D94B41629395C3F3 ON pt_requests (customer_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER INDEX idx_dd21e1a07e3c61f9 RENAME TO idx_81398e097e3c61f9');
        $this->addSql('ALTER TABLE pt_requests DROP CONSTRAINT FK_D94B41629395C3F3');
        $this->addSql('DROP INDEX IDX_D94B41629395C3F3');
        $this->addSql('ALTER TABLE pt_requests ADD customer TEXT NOT NULL');
        $this->addSql('ALTER TABLE pt_requests DROP customer_id');
    }
}
