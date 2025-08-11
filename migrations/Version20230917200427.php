<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230917200427 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE pt_products ADD bexio_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE pt_requests ADD quote_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE pt_requests ADD invoice_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE pt_users ADD bexio_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE pt_users ALTER change_password DROP DEFAULT');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE pt_products DROP bexio_id');
        $this->addSql('ALTER TABLE pt_requests DROP quote_id');
        $this->addSql('ALTER TABLE pt_requests DROP invoice_id');
        $this->addSql('ALTER TABLE pt_users DROP bexio_id');
        $this->addSql('ALTER TABLE pt_users ALTER change_password SET DEFAULT false');
    }
}
