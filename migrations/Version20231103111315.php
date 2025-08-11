<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20231103111315 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SEQUENCE pt_customers_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE pt_customers (id INT NOT NULL, owner_id INT DEFAULT NULL, name VARCHAR(128) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_81398E097E3C61F9 ON pt_customers (owner_id)');
        $this->addSql('ALTER TABLE pt_customers ADD CONSTRAINT FK_81398E097E3C61F9 FOREIGN KEY (owner_id) REFERENCES pt_companies (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE pt_products ADD category VARCHAR(128) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP SEQUENCE customer_id_seq CASCADE');
        $this->addSql('ALTER TABLE pt_customers DROP CONSTRAINT FK_81398E097E3C61F9');
        $this->addSql('DROP TABLE pt_customers');
        $this->addSql('ALTER TABLE pt_products DROP category');
    }
}
