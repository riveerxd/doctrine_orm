<?php

declare(strict_types=1);

namespace DoctrineMigrations;

use Doctrine\DBAL\Schema\Schema;
use Doctrine\Migrations\AbstractMigration;

/**
 * Domaci ukol - tabulky pro katalog produktu
 */
final class Version20240115130000 extends AbstractMigration
{
    public function getDescription(): string
    {
        return 'Vytvori tabulky produkt a sklad pro katalog';
    }

    public function up(Schema $schema): void
    {
        // tabulka produkt
        $this->addSql('CREATE TABLE produkt (
            id INT AUTO_INCREMENT NOT NULL,
            nazev VARCHAR(200) NOT NULL,
            popis LONGTEXT DEFAULT NULL,
            cena NUMERIC(10, 2) NOT NULL,
            pocet_na_sklade INT NOT NULL,
            kategorie VARCHAR(50) NOT NULL,
            ean VARCHAR(13) DEFAULT NULL,
            aktivni TINYINT(1) NOT NULL DEFAULT 1,
            tagy JSON DEFAULT NULL,
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');

        // tabulka sklad
        $this->addSql('CREATE TABLE sklad (
            id INT AUTO_INCREMENT NOT NULL,
            nazev VARCHAR(100) NOT NULL,
            adresa VARCHAR(150) NOT NULL,
            mesto VARCHAR(80) NOT NULL,
            psc VARCHAR(10) NOT NULL,
            kapacita INT NOT NULL,
            plocha_m2 NUMERIC(10, 2) NOT NULL,
            klimatizace TINYINT(1) NOT NULL DEFAULT 0,
            pracovni_doba JSON DEFAULT NULL,
            kontaktni_emaily LONGTEXT DEFAULT NULL COMMENT \'(DC2Type:simple_array)\',
            PRIMARY KEY(id)
        ) DEFAULT CHARACTER SET utf8mb4 COLLATE `utf8mb4_unicode_ci` ENGINE = InnoDB');
    }

    public function down(Schema $schema): void
    {
        $this->addSql('DROP TABLE produkt');
        $this->addSql('DROP TABLE sklad');
    }
}
