<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20231027123133 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SEQUENCE pt_companies_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE pt_price_overrides_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE pt_companies (id INT NOT NULL, name VARCHAR(128) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE pt_price_overrides (id INT NOT NULL, product_id INT NOT NULL, company_id INT NOT NULL, price NUMERIC(10, 2) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_60F2F7064584665A ON pt_price_overrides (product_id)');
        $this->addSql('CREATE INDEX IDX_60F2F706979B1AD6 ON pt_price_overrides (company_id)');
        $this->addSql('ALTER TABLE pt_price_overrides ADD CONSTRAINT FK_60F2F7064584665A FOREIGN KEY (product_id) REFERENCES pt_products (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE pt_price_overrides ADD CONSTRAINT FK_60F2F706979B1AD6 FOREIGN KEY (company_id) REFERENCES pt_companies (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE pt_users ADD company_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE pt_users ADD CONSTRAINT FK_FE2C5217979B1AD6 FOREIGN KEY (company_id) REFERENCES pt_companies (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX IDX_FE2C5217979B1AD6 ON pt_users (company_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE pt_users DROP CONSTRAINT FK_FE2C5217979B1AD6');
        $this->addSql('DROP SEQUENCE pt_companies_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE pt_price_overrides_id_seq CASCADE');
        $this->addSql('ALTER TABLE pt_price_overrides DROP CONSTRAINT FK_60F2F7064584665A');
        $this->addSql('ALTER TABLE pt_price_overrides DROP CONSTRAINT FK_60F2F706979B1AD6');
        $this->addSql('DROP TABLE pt_companies');
        $this->addSql('DROP TABLE pt_price_overrides');
        $this->addSql('DROP INDEX IDX_FE2C5217979B1AD6');
        $this->addSql('ALTER TABLE pt_users DROP company_id');
    }
}
