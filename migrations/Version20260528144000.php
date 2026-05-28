<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260528144000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Add address fields to livraison table';
    }

    public function up(Schema $schema): void
    {
        // Add address fields to livraison table
        $this->addSql('ALTER TABLE livraison ADD adresse VARCHAR(255) DEFAULT NULL');
        $this->addSql('ALTER TABLE livraison ADD ville VARCHAR(100) DEFAULT NULL');
        $this->addSql('ALTER TABLE livraison ADD code_postal VARCHAR(20) DEFAULT NULL');
        $this->addSql('ALTER TABLE livraison ADD pays VARCHAR(100) DEFAULT NULL');
        $this->addSql('ALTER TABLE livraison ADD telephone VARCHAR(20) DEFAULT NULL');
    }

    public function down(Schema $schema): void
    {
        // Remove address fields from livraison table
        $this->addSql('ALTER TABLE livraison DROP adresse');
        $this->addSql('ALTER TABLE livraison DROP ville');
        $this->addSql('ALTER TABLE livraison DROP code_postal');
        $this->addSql('ALTER TABLE livraison DROP pays');
        $this->addSql('ALTER TABLE livraison DROP telephone');
    }
}
