<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250408113852 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            ALTER TABLE cleaning_rota ALTER date_valid_form TYPE TIMESTAMP(0) WITH TIME ZONE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE cleaning_rota ALTER date_valid_util TYPE TIMESTAMP(0) WITH TIME ZONE
        SQL);
        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN cleaning_rota.date_valid_form IS '(DC2Type:datetimetz_immutable)'
        SQL);
        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN cleaning_rota.date_valid_util IS '(DC2Type:datetimetz_immutable)'
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE flat_mate ALTER image DROP NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task ADD generalTask UUID NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task ADD flatMate UUID DEFAULT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task ADD cleaningRota UUID NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task DROP general_task
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task DROP flat_mate
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task DROP cleaning_rota
        SQL);
        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN task.generalTask IS '(DC2Type:uuid)'
        SQL);
        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN task.flatMate IS '(DC2Type:uuid)'
        SQL);
        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN task.cleaningRota IS '(DC2Type:uuid)'
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task ADD CONSTRAINT FK_527EDB251E99253C FOREIGN KEY (generalTask) REFERENCES general_task (id) ON DELETE CASCADE NOT DEFERRABLE INITIALLY IMMEDIATE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task ADD CONSTRAINT FK_527EDB25A6AAC2E6 FOREIGN KEY (flatMate) REFERENCES flat_mate (id) ON DELETE SET NULL NOT DEFERRABLE INITIALLY IMMEDIATE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task ADD CONSTRAINT FK_527EDB2593CBFE7B FOREIGN KEY (cleaningRota) REFERENCES cleaning_rota (id) NOT DEFERRABLE INITIALLY IMMEDIATE
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_527EDB251E99253C ON task (generalTask)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_527EDB25A6AAC2E6 ON task (flatMate)
        SQL);
        $this->addSql(<<<'SQL'
            CREATE INDEX IDX_527EDB2593CBFE7B ON task (cleaningRota)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE SCHEMA public
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task DROP CONSTRAINT FK_527EDB251E99253C
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task DROP CONSTRAINT FK_527EDB25A6AAC2E6
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task DROP CONSTRAINT FK_527EDB2593CBFE7B
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_527EDB251E99253C
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_527EDB25A6AAC2E6
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX IDX_527EDB2593CBFE7B
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task ADD general_task VARCHAR(255) NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task ADD flat_mate VARCHAR(255) NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task ADD cleaning_rota VARCHAR(255) NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task DROP generalTask
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task DROP flatMate
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE task DROP cleaningRota
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE flat_mate ALTER image SET NOT NULL
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE cleaning_rota ALTER date_valid_form TYPE TIMESTAMP(0) WITHOUT TIME ZONE
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE cleaning_rota ALTER date_valid_util TYPE TIMESTAMP(0) WITHOUT TIME ZONE
        SQL);
        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN cleaning_rota.date_valid_form IS '(DC2Type:datetime_immutable)'
        SQL);
        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN cleaning_rota.date_valid_util IS '(DC2Type:datetime_immutable)'
        SQL);
    }
}
