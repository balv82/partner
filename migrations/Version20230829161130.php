<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230829161130 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE position ADD position INT NOT NULL DEFAULT 1');
        $this->addSql('ALTER TABLE position ADD total_price NUMERIC(10, 2) DEFAULT NULL');
        $this->addSql('ALTER TABLE position ADD total_cost NUMERIC(10, 2) DEFAULT NULL');
        $this->addSql('ALTER TABLE position ADD total_gain NUMERIC(10, 2) DEFAULT NULL');
        $this->addSql('ALTER TABLE product ADD type INT NOT NULL DEFAULT 0');
        $this->addSql('ALTER TABLE product ADD estimable BOOLEAN NOT NULL DEFAULT false');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE position DROP position');
        $this->addSql('ALTER TABLE position DROP total_price');
        $this->addSql('ALTER TABLE position DROP total_cost');
        $this->addSql('ALTER TABLE position DROP total_gain');
        $this->addSql('ALTER TABLE product DROP type');
        $this->addSql('ALTER TABLE product DROP estimable');
    }
}
