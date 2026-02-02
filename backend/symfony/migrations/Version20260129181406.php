<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260129181406 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE concert_groupe (concert_id INT NOT NULL, groupe_id INT NOT NULL, INDEX IDX_A1B69CA083C97B2E (concert_id), INDEX IDX_A1B69CA07A45358C (groupe_id), PRIMARY KEY (concert_id, groupe_id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci`');
        $this->addSql('ALTER TABLE concert_groupe ADD CONSTRAINT FK_A1B69CA083C97B2E FOREIGN KEY (concert_id) REFERENCES concert (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE concert_groupe ADD CONSTRAINT FK_A1B69CA07A45358C FOREIGN KEY (groupe_id) REFERENCES groupe (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE concert ADD date_concert DATETIME NOT NULL, ADD salle_id INT NOT NULL');
        $this->addSql('ALTER TABLE concert ADD CONSTRAINT FK_D57C02D2DC304035 FOREIGN KEY (salle_id) REFERENCES salle (id)');
        $this->addSql('CREATE INDEX IDX_D57C02D2DC304035 ON concert (salle_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE concert_groupe DROP FOREIGN KEY FK_A1B69CA083C97B2E');
        $this->addSql('ALTER TABLE concert_groupe DROP FOREIGN KEY FK_A1B69CA07A45358C');
        $this->addSql('DROP TABLE concert_groupe');
        $this->addSql('ALTER TABLE concert DROP FOREIGN KEY FK_D57C02D2DC304035');
        $this->addSql('DROP INDEX IDX_D57C02D2DC304035 ON concert');
        $this->addSql('ALTER TABLE concert DROP date_concert, DROP salle_id');
    }
}
