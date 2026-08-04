<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Auto-generated Migration: Please modify to your needs!
 */
final class Version20260729140249 extends AbstractMigration
{
    public function getDescription(): string
    {
        return '';
    }

    public function up(Schema $schema): void
    {
        // this up() migration is auto-generated, please modify it to your needs
        $this->addSql('CREATE TABLE collaborateur (id INT AUTO_INCREMENT NOT NULL, matricule VARCHAR(50) NOT NULL, nom VARCHAR(100) NOT NULL, prenom VARCHAR(100) NOT NULL, telephone VARCHAR(20) DEFAULT NULL, adresse VARCHAR(255) DEFAULT NULL, date_recrutement DATE DEFAULT NULL, statut VARCHAR(50) DEFAULT NULL, poste VARCHAR(100) DEFAULT NULL, utilisateur_id INT DEFAULT NULL, pole_id INT DEFAULT NULL, UNIQUE INDEX UNIQ_770CBCD312B2DC9C (matricule), UNIQUE INDEX UNIQ_770CBCD3FB88E14F (utilisateur_id), INDEX IDX_770CBCD3419C3385 (pole_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE conge (id INT AUTO_INCREMENT NOT NULL, date_debut DATE NOT NULL, date_fin DATE NOT NULL, type VARCHAR(100) NOT NULL, statut VARCHAR(50) NOT NULL, motif LONGTEXT DEFAULT NULL, collaborateur_id INT NOT NULL, INDEX IDX_2ED89348A848E3B1 (collaborateur_id), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE pole (id INT AUTO_INCREMENT NOT NULL, nom VARCHAR(100) NOT NULL, description VARCHAR(255) DEFAULT NULL, PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('CREATE TABLE utilisateur (id INT AUTO_INCREMENT NOT NULL, email VARCHAR(150) NOT NULL, password VARCHAR(255) NOT NULL, role VARCHAR(50) NOT NULL, UNIQUE INDEX UNIQ_1D1C63B3E7927C74 (email), PRIMARY KEY(id)) DEFAULT CHARACTER SET utf8mb4');
        $this->addSql('ALTER TABLE collaborateur ADD CONSTRAINT FK_770CBCD3FB88E14F FOREIGN KEY (utilisateur_id) REFERENCES utilisateur (id)');
        $this->addSql('ALTER TABLE collaborateur ADD CONSTRAINT FK_770CBCD3419C3385 FOREIGN KEY (pole_id) REFERENCES pole (id)');
        $this->addSql('ALTER TABLE conge ADD CONSTRAINT FK_2ED89348A848E3B1 FOREIGN KEY (collaborateur_id) REFERENCES collaborateur (id)');
    }

    public function down(Schema $schema): void
    {
        // this down() migration is auto-generated, please modify it to your needs
        $this->addSql('ALTER TABLE collaborateur DROP FOREIGN KEY FK_770CBCD3FB88E14F');
        $this->addSql('ALTER TABLE collaborateur DROP FOREIGN KEY FK_770CBCD3419C3385');
        $this->addSql('ALTER TABLE conge DROP FOREIGN KEY FK_2ED89348A848E3B1');
        $this->addSql('DROP TABLE collaborateur');
        $this->addSql('DROP TABLE conge');
        $this->addSql('DROP TABLE pole');
        $this->addSql('DROP TABLE utilisateur');
    }
}
