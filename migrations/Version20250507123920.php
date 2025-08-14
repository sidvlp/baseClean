<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250507123920 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE cleaning_rota RENAME COLUMN date_valid_form TO date_valid_from');
        $this->addSql('ALTER TABLE cleaning_rota RENAME COLUMN date_valid_util TO date_valid_until');

        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN cleaning_rota.date_valid_from IS '(DC2Type:datetimetz_immutable)'
        SQL);
        $this->addSql(<<<'SQL'
            COMMENT ON COLUMN cleaning_rota.date_valid_until IS '(DC2Type:datetimetz_immutable)'
        SQL);
    }

    public function down(Schema $schema): void
    {
        $this->addSql('ALTER TABLE cleaning_rota RENAME COLUMN date_valid_from TO date_valid_form');
        $this->addSql('ALTER TABLE cleaning_rota RENAME COLUMN date_valid_until TO date_valid_util');

        $this->addSql("COMMENT ON COLUMN cleaning_rota.date_valid_form IS '(DC2Type:datetimetz_immutable)'");
        $this->addSql("COMMENT ON COLUMN cleaning_rota.date_valid_util IS '(DC2Type:datetimetz_immutable)'");
    }

}
