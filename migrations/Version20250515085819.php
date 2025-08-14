<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20250515085819 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            DROP INDEX uniq_bfd7ae04e7927c74
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE flat_mate RENAME COLUMN email TO username
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX UNIQ_BFD7AE04F85E0677 ON flat_mate (username)
        SQL);
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql(<<<'SQL'
            CREATE SCHEMA public
        SQL);
        $this->addSql(<<<'SQL'
            DROP INDEX UNIQ_BFD7AE04F85E0677
        SQL);
        $this->addSql(<<<'SQL'
            ALTER TABLE flat_mate RENAME COLUMN username TO email
        SQL);
        $this->addSql(<<<'SQL'
            CREATE UNIQUE INDEX uniq_bfd7ae04e7927c74 ON flat_mate (email)
        SQL);
    }
}
