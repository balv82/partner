<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20240517084021 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE pt_products ADD pricing_type VARCHAR(16) NOT NULL DEFAULT \'fixed\'');
        $this->addSql('ALTER TABLE pt_products ADD data JSON DEFAULT NULL');

        $this->addSql('COMMENT ON COLUMN pt_users.last_ack_time IS \'(DC2Type:datetime_immutable)\'');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE pt_products DROP pricing_type');
        $this->addSql('ALTER TABLE pt_products DROP data');

    }
}
