<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20230830202131 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('DROP SEQUENCE comment_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE product_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE request_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE user_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE position_id_seq CASCADE');
        $this->addSql('CREATE SEQUENCE pt_comments_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE pt_positions_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE pt_products_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE pt_requests_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE pt_users_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE pt_comments (id INT NOT NULL, author_id INT NOT NULL, request_id INT NOT NULL, content TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_FD500119F675F31B ON pt_comments (author_id)');
        $this->addSql('CREATE INDEX IDX_FD500119427EB8A5 ON pt_comments (request_id)');
        $this->addSql('COMMENT ON COLUMN pt_comments.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE pt_positions (id INT NOT NULL, request_id INT NOT NULL, product_id INT NOT NULL, amount NUMERIC(10, 2) DEFAULT NULL, position INT NOT NULL, total_price NUMERIC(10, 2) DEFAULT NULL, total_cost NUMERIC(10, 2) DEFAULT NULL, total_gain NUMERIC(10, 2) DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_69ED4AFD427EB8A5 ON pt_positions (request_id)');
        $this->addSql('CREATE INDEX IDX_69ED4AFD4584665A ON pt_positions (product_id)');
        $this->addSql('CREATE TABLE pt_products (id INT NOT NULL, name VARCHAR(128) NOT NULL, cost NUMERIC(10, 2) NOT NULL, price NUMERIC(10, 2) NOT NULL, type INT NOT NULL, estimable BOOLEAN NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE pt_requests (id INT NOT NULL, requestor_id INT NOT NULL, validator_id INT DEFAULT NULL, tnr VARCHAR(8) NOT NULL, customer TEXT NOT NULL, status INT NOT NULL, title VARCHAR(255) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX IDX_D94B4162A7F43455 ON pt_requests (requestor_id)');
        $this->addSql('CREATE INDEX IDX_D94B4162B0644AEC ON pt_requests (validator_id)');
        $this->addSql('COMMENT ON COLUMN pt_requests.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE pt_users (id INT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, display_name VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX UNIQ_FE2C5217E7927C74 ON pt_users (email)');
        $this->addSql('ALTER TABLE pt_comments ADD CONSTRAINT FK_FD500119F675F31B FOREIGN KEY (author_id) REFERENCES pt_users (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE pt_comments ADD CONSTRAINT FK_FD500119427EB8A5 FOREIGN KEY (request_id) REFERENCES pt_requests (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE pt_positions ADD CONSTRAINT FK_69ED4AFD427EB8A5 FOREIGN KEY (request_id) REFERENCES pt_requests (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE pt_positions ADD CONSTRAINT FK_69ED4AFD4584665A FOREIGN KEY (product_id) REFERENCES pt_products (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE pt_requests ADD CONSTRAINT FK_D94B4162A7F43455 FOREIGN KEY (requestor_id) REFERENCES pt_users (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE pt_requests ADD CONSTRAINT FK_D94B4162B0644AEC FOREIGN KEY (validator_id) REFERENCES pt_users (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE request DROP CONSTRAINT fk_3b978f9fa7f43455');
        $this->addSql('ALTER TABLE request DROP CONSTRAINT fk_3b978f9fb0644aec');
        $this->addSql('ALTER TABLE comment DROP CONSTRAINT fk_9474526cf675f31b');
        $this->addSql('ALTER TABLE comment DROP CONSTRAINT fk_9474526c427eb8a5');
        $this->addSql('ALTER TABLE position DROP CONSTRAINT fk_462ce4f5427eb8a5');
        $this->addSql('ALTER TABLE position DROP CONSTRAINT fk_462ce4f54584665a');
        $this->addSql('DROP TABLE request');
        $this->addSql('DROP TABLE comment');
        $this->addSql('DROP TABLE "user"');
        $this->addSql('DROP TABLE product');
        $this->addSql('DROP TABLE position');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE SCHEMA public');
        $this->addSql('DROP SEQUENCE pt_comments_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE pt_positions_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE pt_products_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE pt_requests_id_seq CASCADE');
        $this->addSql('DROP SEQUENCE pt_users_id_seq CASCADE');
        $this->addSql('CREATE SEQUENCE comment_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE product_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE request_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE user_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE SEQUENCE position_id_seq INCREMENT BY 1 MINVALUE 1 START 1');
        $this->addSql('CREATE TABLE request (id INT NOT NULL, requestor_id INT NOT NULL, validator_id INT DEFAULT NULL, tnr VARCHAR(8) NOT NULL, customer TEXT NOT NULL, status INT NOT NULL, title VARCHAR(255) DEFAULT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX idx_3b978f9fb0644aec ON request (validator_id)');
        $this->addSql('CREATE INDEX idx_3b978f9fa7f43455 ON request (requestor_id)');
        $this->addSql('COMMENT ON COLUMN request.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE comment (id INT NOT NULL, author_id INT NOT NULL, request_id INT NOT NULL, content TEXT NOT NULL, created_at TIMESTAMP(0) WITHOUT TIME ZONE NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX idx_9474526c427eb8a5 ON comment (request_id)');
        $this->addSql('CREATE INDEX idx_9474526cf675f31b ON comment (author_id)');
        $this->addSql('COMMENT ON COLUMN comment.created_at IS \'(DC2Type:datetime_immutable)\'');
        $this->addSql('CREATE TABLE "user" (id INT NOT NULL, email VARCHAR(180) NOT NULL, roles JSON NOT NULL, password VARCHAR(255) NOT NULL, display_name VARCHAR(255) NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE UNIQUE INDEX uniq_8d93d649e7927c74 ON "user" (email)');
        $this->addSql('CREATE TABLE product (id INT NOT NULL, name VARCHAR(128) NOT NULL, cost NUMERIC(10, 2) NOT NULL, price NUMERIC(10, 2) NOT NULL, type INT DEFAULT 0 NOT NULL, estimable BOOLEAN DEFAULT false NOT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE TABLE position (id INT NOT NULL, request_id INT NOT NULL, product_id INT NOT NULL, amount NUMERIC(10, 2) DEFAULT NULL, "position" INT DEFAULT 1 NOT NULL, total_price NUMERIC(10, 2) DEFAULT NULL, total_cost NUMERIC(10, 2) DEFAULT NULL, total_gain NUMERIC(10, 2) DEFAULT NULL, PRIMARY KEY(id))');
        $this->addSql('CREATE INDEX idx_462ce4f54584665a ON position (product_id)');
        $this->addSql('CREATE INDEX idx_462ce4f5427eb8a5 ON position (request_id)');
        $this->addSql('ALTER TABLE request ADD CONSTRAINT fk_3b978f9fa7f43455 FOREIGN KEY (requestor_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE request ADD CONSTRAINT fk_3b978f9fb0644aec FOREIGN KEY (validator_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE comment ADD CONSTRAINT fk_9474526cf675f31b FOREIGN KEY (author_id) REFERENCES "user" (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE comment ADD CONSTRAINT fk_9474526c427eb8a5 FOREIGN KEY (request_id) REFERENCES request (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE position ADD CONSTRAINT fk_462ce4f5427eb8a5 FOREIGN KEY (request_id) REFERENCES request (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE position ADD CONSTRAINT fk_462ce4f54584665a FOREIGN KEY (product_id) REFERENCES product (id) NOT DEFERRABLE INITIALLY IMMEDIATE');
        $this->addSql('ALTER TABLE pt_comments DROP CONSTRAINT FK_FD500119F675F31B');
        $this->addSql('ALTER TABLE pt_comments DROP CONSTRAINT FK_FD500119427EB8A5');
        $this->addSql('ALTER TABLE pt_positions DROP CONSTRAINT FK_69ED4AFD427EB8A5');
        $this->addSql('ALTER TABLE pt_positions DROP CONSTRAINT FK_69ED4AFD4584665A');
        $this->addSql('ALTER TABLE pt_requests DROP CONSTRAINT FK_D94B4162A7F43455');
        $this->addSql('ALTER TABLE pt_requests DROP CONSTRAINT FK_D94B4162B0644AEC');
        $this->addSql('DROP TABLE pt_comments');
        $this->addSql('DROP TABLE pt_positions');
        $this->addSql('DROP TABLE pt_products');
        $this->addSql('DROP TABLE pt_requests');
        $this->addSql('DROP TABLE pt_users');
    }
}
