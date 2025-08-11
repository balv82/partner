<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230824200336 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE request ADD validator_id INT DEFAULT NULL');
        $this->addSql('ALTER TABLE request ALTER created_at DROP DEFAULT');
        $this->addSql('ALTER TABLE request ADD CONSTRAINT FK_3B978F9FB0644AEC FOREIGN KEY (validator_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('CREATE INDEX IDX_3B978F9FB0644AEC ON request (validator_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('ALTER TABLE request DROP CONSTRAINT FK_3B978F9FB0644AEC');
        $this->addSql('DROP INDEX IDX_3B978F9FB0644AEC');
        $this->addSql('ALTER TABLE request DROP validator_id');
        $this->addSql('ALTER TABLE request ALTER created_at SET DEFAULT \'now()\'');
    }
}
