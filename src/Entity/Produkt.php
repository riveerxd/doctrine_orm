<?php

namespace App\Entity;

use App\Repository\ProduktRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ProduktRepository::class)]
#[ORM\Table(name: 'produkt')]
class Produkt
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 200)]
    private ?string $nazev = null;

    #[ORM\Column(type: Types::TEXT, nullable: true)]
    private ?string $popis = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $cena = null;

    #[ORM\Column]
    private ?int $pocet_na_sklade = null;

    #[ORM\Column(length: 50)]
    private ?string $kategorie = null;

    #[ORM\Column(length: 13, nullable: true)]
    private ?string $ean = null;

    #[ORM\Column]
    private ?bool $aktivni = true;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $tagy = null;  // tagy

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getNazev(): ?string
    {
        return $this->nazev;
    }

    public function setNazev(string $nazev): self
    {
        $this->nazev = $nazev;
        return $this;
    }

    public function getPopis(): ?string
    {
        return $this->popis;
    }

    public function setPopis(?string $popis): self
    {
        $this->popis = $popis;
        return $this;
    }

    public function getCena(): ?string
    {
        return $this->cena;
    }

    public function setCena(string $cena): self
    {
        $this->cena = $cena;
        return $this;
    }

    public function getPocetNaSklade(): ?int
    {
        return $this->pocet_na_sklade;
    }

    public function setPocetNaSklade(int $pocet): self
    {
        $this->pocet_na_sklade = $pocet;
        return $this;
    }

    public function getKategorie(): ?string
    {
        return $this->kategorie;
    }

    public function setKategorie(string $kategorie): self
    {
        $this->kategorie = $kategorie;
        return $this;
    }

    public function getEan(): ?string
    {
        return $this->ean;
    }

    public function setEan(?string $ean): self
    {
        $this->ean = $ean;
        return $this;
    }

    public function isAktivni(): ?bool
    {
        return $this->aktivni;
    }

    public function setAktivni(bool $aktivni): self
    {
        $this->aktivni = $aktivni;
        return $this;
    }

    public function getTagy(): ?array
    {
        return $this->tagy;
    }

    public function setTagy(?array $tagy): self
    {
        $this->tagy = $tagy;
        return $this;
    }

    public function pridejTag(string $tag): self
    {
        if ($this->tagy === null) {
            $this->tagy = [];
        }
        if (!in_array($tag, $this->tagy)) {
            $this->tagy[] = $tag;
        }
        return $this;
    }
}
