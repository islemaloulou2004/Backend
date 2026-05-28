<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260523212932 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE categorie (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, description LONGTEXT DEFAULT NULL, image VARCHAR(255) DEFAULT NULL, status TINYINT(1) NOT NULL, created_at DATETIME NOT NULL, UNIQUE INDEX UNIQ_497DD634989D9B62 (slug), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE commande (id INT AUTO_INCREMENT NOT NULL, client_id INT NOT NULL, date_commande DATETIME NOT NULL, statut_commande VARCHAR(100) NOT NULL, montant_total NUMERIC(10, 2) NOT NULL, reference VARCHAR(100) NOT NULL, note LONGTEXT DEFAULT NULL, UNIQUE INDEX UNIQ_6EEAA67DAEA34913 (reference), INDEX IDX_6EEAA67D19EB6921 (client_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE compte_comptable (id INT AUTO_INCREMENT NOT NULL, numero_compte VARCHAR(20) NOT NULL, nom_compte VARCHAR(255) NOT NULL, type_compte VARCHAR(50) NOT NULL, solde NUMERIC(15, 2) NOT NULL, solde_initial NUMERIC(15, 2) NOT NULL, description LONGTEXT DEFAULT NULL, actif TINYINT(1) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_98EA7D559731415A (numero_compte), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE facture (id INT AUTO_INCREMENT NOT NULL, commande_id INT DEFAULT NULL, client_id INT NOT NULL, numero_facture VARCHAR(100) NOT NULL, date_facture DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', date_echeance DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', montant_ht NUMERIC(10, 2) NOT NULL, montant_ttc NUMERIC(10, 2) NOT NULL, montant_tva NUMERIC(10, 2) NOT NULL, taux_tva NUMERIC(5, 2) NOT NULL, statut VARCHAR(50) NOT NULL, type_facture VARCHAR(50) NOT NULL, notes LONGTEXT DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_FE86641038D27AB1 (numero_facture), INDEX IDX_FE86641082EA2E54 (commande_id), INDEX IDX_FE86641019EB6921 (client_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE ligne_commande (id INT AUTO_INCREMENT NOT NULL, commande_id INT NOT NULL, produit_id INT NOT NULL, quantite INT NOT NULL, prix_unitaire NUMERIC(10, 2) NOT NULL, sous_total NUMERIC(10, 2) NOT NULL, INDEX IDX_3170B74B82EA2E54 (commande_id), INDEX IDX_3170B74BF347EFB (produit_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE livraison (id INT AUTO_INCREMENT NOT NULL, commande_id INT NOT NULL, societe_livraison_id INT DEFAULT NULL, date_expedition DATETIME DEFAULT NULL, date_livraison_prevue DATETIME DEFAULT NULL, date_livraison_reelle DATETIME DEFAULT NULL, statut_livraison VARCHAR(50) NOT NULL, numero_suivi VARCHAR(100) DEFAULT NULL, frais_livraison NUMERIC(10, 2) NOT NULL, type_livraison VARCHAR(50) NOT NULL, UNIQUE INDEX UNIQ_A60C9F1F82EA2E54 (commande_id), INDEX IDX_A60C9F1F448E9678 (societe_livraison_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE notification (id INT AUTO_INCREMENT NOT NULL, utilisateur_id INT DEFAULT NULL, titre VARCHAR(255) NOT NULL, message LONGTEXT NOT NULL, type_notification VARCHAR(100) NOT NULL, canal VARCHAR(50) NOT NULL, statut VARCHAR(50) NOT NULL, is_read TINYINT(1) NOT NULL, lien VARCHAR(255) DEFAULT NULL, role_cible VARCHAR(50) NOT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', INDEX IDX_BF5476CAFB88E14F (utilisateur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE paiement (id INT AUTO_INCREMENT NOT NULL, commande_id INT NOT NULL, reference VARCHAR(100) NOT NULL, montant DOUBLE PRECISION NOT NULL, mode_paiement VARCHAR(50) NOT NULL, statut VARCHAR(50) NOT NULL, transaction_id VARCHAR(255) DEFAULT NULL, date_paiement DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_B1DC7A1EAEA34913 (reference), INDEX IDX_B1DC7A1E82EA2E54 (commande_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE prescription (id_prescription INT AUTO_INCREMENT NOT NULL, commande_id INT DEFAULT NULL, client_id INT NOT NULL, date_upload DATETIME NOT NULL, fichier VARCHAR(255) NOT NULL, sphere_od VARCHAR(10) DEFAULT NULL, cylindre_od VARCHAR(10) DEFAULT NULL, axe_od VARCHAR(10) DEFAULT NULL, addition_od VARCHAR(10) DEFAULT NULL, sphere_og VARCHAR(10) DEFAULT NULL, cylindre_og VARCHAR(10) DEFAULT NULL, axe_og VARCHAR(10) DEFAULT NULL, addition_og VARCHAR(10) DEFAULT NULL, ecart_pupillaire VARCHAR(10) DEFAULT NULL, statut_validation VARCHAR(50) NOT NULL, commentaire LONGTEXT DEFAULT NULL, INDEX IDX_1FBFB8D982EA2E54 (commande_id), INDEX IDX_1FBFB8D919EB6921 (client_id), PRIMARY KEY(id_prescription)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE produit (id INT AUTO_INCREMENT NOT NULL, categorie_id INT NOT NULL, nom VARCHAR(255) NOT NULL, slug VARCHAR(255) NOT NULL, description LONGTEXT NOT NULL, prix DOUBLE PRECISION NOT NULL, stock INT NOT NULL, image_url VARCHAR(255) DEFAULT NULL, updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', taux_promotion DOUBLE PRECISION DEFAULT NULL, type VARCHAR(20) NOT NULL, genre VARCHAR(20) NOT NULL, status TINYINT(1) NOT NULL, marque VARCHAR(255) DEFAULT NULL, UNIQUE INDEX UNIQ_29A5EC27989D9B62 (slug), INDEX IDX_29A5EC27BCF5E72D (categorie_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE setting (id INT AUTO_INCREMENT NOT NULL, site_title VARCHAR(255) DEFAULT NULL, site_url VARCHAR(255) DEFAULT NULL, default_timezone VARCHAR(255) DEFAULT NULL, light_logo VARCHAR(255) DEFAULT NULL, dark_logo VARCHAR(255) DEFAULT NULL, favicon VARCHAR(255) DEFAULT NULL, mail_host VARCHAR(255) DEFAULT NULL, mail_port INT DEFAULT NULL, mail_username VARCHAR(255) DEFAULT NULL, mail_password VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE societe_livraison (id INT AUTO_INCREMENT NOT NULL, nom_societe VARCHAR(255) NOT NULL, telephone VARCHAR(20) NOT NULL, siege VARCHAR(255) NOT NULL, adresse VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE transaction_comptable (id INT AUTO_INCREMENT NOT NULL, facture_id INT DEFAULT NULL, paiement_id INT DEFAULT NULL, reference VARCHAR(100) NOT NULL, date_transaction DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', montant NUMERIC(10, 2) NOT NULL, type_transaction VARCHAR(50) NOT NULL, categorie VARCHAR(100) NOT NULL, description LONGTEXT DEFAULT NULL, statut VARCHAR(50) NOT NULL, mode_paiement VARCHAR(50) DEFAULT NULL, reference_externe VARCHAR(255) DEFAULT NULL, created_at DATETIME NOT NULL COMMENT \'(DC2Type:datetime_immutable)\', updated_at DATETIME DEFAULT NULL COMMENT \'(DC2Type:datetime_immutable)\', UNIQUE INDEX UNIQ_1843D824AEA34913 (reference), INDEX IDX_1843D8247F2DEE08 (facture_id), INDEX IDX_1843D8242A4C4478 (paiement_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(180) NOT NULL, password VARCHAR(255) NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, telephone VARCHAR(20) DEFAULT NULL, ville VARCHAR(100) DEFAULT NULL, adresse VARCHAR(255) DEFAULT NULL, code_postal VARCHAR(20) DEFAULT NULL, pays VARCHAR(100) DEFAULT NULL, date_naissance DATE DEFAULT NULL, roles JSON NOT NULL COMMENT \'(DC2Type:json)\', is_active TINYINT(1) NOT NULL, created_at DATETIME NOT NULL, updated_at DATETIME DEFAULT NULL, type VARCHAR(255) NOT NULL, UNIQUE INDEX UNIQ_1D1C63B3E7927C74 (email), UNIQUE INDEX UNIQ_1D1C63B3450FF010 (telephone), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
        $this->addSql('ALTER TABLE commande ADD CONSTRAINT FK_6EEAA67D19EB6921 FOREIGN KEY (client_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE facture ADD CONSTRAINT FK_FE86641082EA2E54 FOREIGN KEY (commande_id) REFERENCES commande (id)');
        $this->addSql('ALTER TABLE facture ADD CONSTRAINT FK_FE86641019EB6921 FOREIGN KEY (client_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE ligne_commande ADD CONSTRAINT FK_3170B74B82EA2E54 FOREIGN KEY (commande_id) REFERENCES commande (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE ligne_commande ADD CONSTRAINT FK_3170B74BF347EFB FOREIGN KEY (produit_id) REFERENCES produit (id)');
        $this->addSql('ALTER TABLE livraison ADD CONSTRAINT FK_A60C9F1F82EA2E54 FOREIGN KEY (commande_id) REFERENCES commande (id)');
        $this->addSql('ALTER TABLE livraison ADD CONSTRAINT FK_A60C9F1F448E9678 FOREIGN KEY (societe_livraison_id) REFERENCES societe_livraison (id)');
        $this->addSql('ALTER TABLE notification ADD CONSTRAINT FK_BF5476CAFB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE paiement ADD CONSTRAINT FK_B1DC7A1E82EA2E54 FOREIGN KEY (commande_id) REFERENCES commande (id)');
        $this->addSql('ALTER TABLE prescription ADD CONSTRAINT FK_1FBFB8D982EA2E54 FOREIGN KEY (commande_id) REFERENCES commande (id) ON DELETE SET NULL');
        $this->addSql('ALTER TABLE prescription ADD CONSTRAINT FK_1FBFB8D919EB6921 FOREIGN KEY (client_id) REFERENCES utilisateur (id) ON DELETE CASCADE');
        $this->addSql('ALTER TABLE produit ADD CONSTRAINT FK_29A5EC27BCF5E72D FOREIGN KEY (categorie_id) REFERENCES categorie (id)');
        $this->addSql('ALTER TABLE transaction_comptable ADD CONSTRAINT FK_1843D8247F2DEE08 FOREIGN KEY (facture_id) REFERENCES facture (id)');
        $this->addSql('ALTER TABLE transaction_comptable ADD CONSTRAINT FK_1843D8242A4C4478 FOREIGN KEY (paiement_id) REFERENCES paiement (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE commande DROP FOREIGN KEY FK_6EEAA67D19EB6921');
        $this->addSql('ALTER TABLE facture DROP FOREIGN KEY FK_FE86641082EA2E54');
        $this->addSql('ALTER TABLE facture DROP FOREIGN KEY FK_FE86641019EB6921');
        $this->addSql('ALTER TABLE ligne_commande DROP FOREIGN KEY FK_3170B74B82EA2E54');
        $this->addSql('ALTER TABLE ligne_commande DROP FOREIGN KEY FK_3170B74BF347EFB');
        $this->addSql('ALTER TABLE livraison DROP FOREIGN KEY FK_A60C9F1F82EA2E54');
        $this->addSql('ALTER TABLE livraison DROP FOREIGN KEY FK_A60C9F1F448E9678');
        $this->addSql('ALTER TABLE notification DROP FOREIGN KEY FK_BF5476CAFB88E14F');
        $this->addSql('ALTER TABLE paiement DROP FOREIGN KEY FK_B1DC7A1E82EA2E54');
        $this->addSql('ALTER TABLE prescription DROP FOREIGN KEY FK_1FBFB8D982EA2E54');
        $this->addSql('ALTER TABLE prescription DROP FOREIGN KEY FK_1FBFB8D919EB6921');
        $this->addSql('ALTER TABLE produit DROP FOREIGN KEY FK_29A5EC27BCF5E72D');
        $this->addSql('ALTER TABLE transaction_comptable DROP FOREIGN KEY FK_1843D8247F2DEE08');
        $this->addSql('ALTER TABLE transaction_comptable DROP FOREIGN KEY FK_1843D8242A4C4478');
        $this->addSql('DROP TABLE categorie');
        $this->addSql('DROP TABLE commande');
        $this->addSql('DROP TABLE compte_comptable');
        $this->addSql('DROP TABLE facture');
        $this->addSql('DROP TABLE ligne_commande');
        $this->addSql('DROP TABLE livraison');
        $this->addSql('DROP TABLE notification');
        $this->addSql('DROP TABLE paiement');
        $this->addSql('DROP TABLE prescription');
        $this->addSql('DROP TABLE produit');
        $this->addSql('DROP TABLE setting');
        $this->addSql('DROP TABLE societe_livraison');
        $this->addSql('DROP TABLE transaction_comptable');
        $this->addSql('DROP TABLE utilisateur');
    }
}
