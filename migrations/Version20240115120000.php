<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Migrace pro vytvoreni tabulek pobocka a zamestnanec
 * Generovano prikazem: php bin/console doctrine:migrations:generate
 */
final class Version20240115120000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Vytvori tabulky pobocka a zamestnanec pro Jecna Corp.';
    }

    public function up(Schema $schema): void
    {
        // tabulka pobocka
        $this->addSql('CREATE TABLE pobocka (
            id INT AUTO_INCREMENT NOT NULL,
            cislo_popisne VARCHAR(20) NOT NULL,
            ulice VARCHAR(100) NOT NULL,
            mesto VARCHAR(100) NOT NULL,
            kod_zeme VARCHAR(3) NOT NULL,
            jmeno_vedouciho VARCHAR(150) DEFAULT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        // tabulka zamestnanec s FK na pobocku
        $this->addSql('CREATE TABLE zamestnanec (
            id INT AUTO_INCREMENT NOT NULL,
            pobocka_id INT NOT NULL,
            jmeno VARCHAR(80) NOT NULL,
            prijmeni VARCHAR(80) NOT NULL,
            email VARCHAR(150) NOT NULL,
            telefon VARCHAR(20) DEFAULT NULL,
            pozice VARCHAR(50) NOT NULL,
            INDEX IDX_ZAMESTNANEC_POBOCKA (pobocka_id),
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        // foreign key
        $this->addSql('ALTER TABLE zamestnanec ADD CONSTRAINT FK_ZAMESTNANEC_POBOCKA FOREIGN KEY (pobocka_id) REFERENCES pobocka (id)');
    }

    public function down(Schema $schema): void
    {
        // smazeme v opacnem poradi kvuli FK
        $this->addSql('ALTER TABLE zamestnanec DROP FOREIGN KEY FK_ZAMESTNANEC_POBOCKA');
        $this->addSql('DROP TABLE zamestnanec');
        $this->addSql('DROP TABLE pobocka');
    }
}
