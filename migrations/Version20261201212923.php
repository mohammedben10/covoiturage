<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20261201212923 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE vehicle DROP FOREIGN KEY `FK_1B80E486C3423909`');
        $this->addSql('DROP INDEX IDX_1B80E486C3423909 ON vehicle');
        $this->addSql('ALTER TABLE vehicle ADD color VARCHAR(30) DEFAULT NULL, CHANGE driver_id owner_id INT NOT NULL');
        $this->addSql('ALTER TABLE vehicle ADD CONSTRAINT FK_1B80E4867E3C61F9 FOREIGN KEY (owner_id) REFERENCES user (id)');
        $this->addSql('CREATE UNIQUE INDEX uniq_vehicle_plate ON vehicle (license_plate)');
        $this->addSql('CREATE INDEX IDX_1B80E4867E3C61F9 ON vehicle (owner_id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE vehicle DROP FOREIGN KEY FK_1B80E4867E3C61F9');
        $this->addSql('DROP INDEX uniq_vehicle_plate ON vehicle');
        $this->addSql('DROP INDEX IDX_1B80E4867E3C61F9 ON vehicle');
        $this->addSql('ALTER TABLE vehicle DROP color, CHANGE owner_id driver_id INT NOT NULL');
        $this->addSql('ALTER TABLE vehicle ADD CONSTRAINT `FK_1B80E486C3423909` FOREIGN KEY (driver_id) REFERENCES user (id) ON UPDATE NO ACTION ON DELETE NO ACTION');
        $this->addSql('CREATE INDEX IDX_1B80E486C3423909 ON vehicle (driver_id)');
    }
}
