<?php

namespace App\Entity;

use App\Repository\SkladRepository;
use Doctrine\DBAL\Types\Types;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SkladRepository::class)]
#[ORM\Table(name: 'sklad')]
class Sklad
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 100)]
    private ?string $nazev = null;

    #[ORM\Column(length: 150)]
    private ?string $adresa = null;

    #[ORM\Column(length: 80)]
    private ?string $mesto = null;

    #[ORM\Column(length: 10)]
    private ?string $psc = null;

    #[ORM\Column]
    private ?int $kapacita = null;

    #[ORM\Column(type: Types::DECIMAL, precision: 10, scale: 2)]
    private ?string $plocha_m2 = null;

    #[ORM\Column]
    private ?bool $klimatizace = false;

    #[ORM\Column(type: Types::JSON, nullable: true)]
    private ?array $pracovni_doba = null;

    #[ORM\Column(type: Types::SIMPLE_ARRAY, nullable: true)]
    private ?array $kontaktni_emaily = null;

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

    public function getAdresa(): ?string
    {
        return $this->adresa;
    }

    public function setAdresa(string $adresa): self
    {
        $this->adresa = $adresa;
        return $this;
    }

    public function getMesto(): ?string
    {
        return $this->mesto;
    }

    public function setMesto(string $mesto): self
    {
        $this->mesto = $mesto;
        return $this;
    }

    public function getPsc(): ?string
    {
        return $this->psc;
    }

    public function setPsc(string $psc): self
    {
        $this->psc = $psc;
        return $this;
    }

    public function getKapacita(): ?int
    {
        return $this->kapacita;
    }

    public function setKapacita(int $kapacita): self
    {
        $this->kapacita = $kapacita;
        return $this;
    }

    public function getPlochaM2(): ?string
    {
        return $this->plocha_m2;
    }

    public function setPlochaM2(string $plocha): self
    {
        $this->plocha_m2 = $plocha;
        return $this;
    }

    public function hasKlimatizace(): ?bool
    {
        return $this->klimatizace;
    }

    public function setKlimatizace(bool $klimatizace): self
    {
        $this->klimatizace = $klimatizace;
        return $this;
    }

    public function getPracovniDoba(): ?array
    {
        return $this->pracovni_doba;
    }

    public function setPracovniDoba(?array $doba): self
    {
        $this->pracovni_doba = $doba;
        return $this;
    }

    public function getKontaktniEmaily(): ?array
    {
        return $this->kontaktni_emaily;
    }

    public function setKontaktniEmaily(?array $emaily): self
    {
        $this->kontaktni_emaily = $emaily;
        return $this;
    }

    public function pridejEmail(string $email): self
    {
        if ($this->kontaktni_emaily === null) {
            $this->kontaktni_emaily = [];
        }
        $this->kontaktni_emaily[] = $email;
        return $this;
    }
}
