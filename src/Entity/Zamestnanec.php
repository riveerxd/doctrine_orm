<?php

namespace App\Entity;

use App\Repository\ZamestnanecRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: ZamestnanecRepository::class)]
#[ORM\Table(name: 'zamestnanec')]
class Zamestnanec
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 80)]
    private ?string $jmeno = null;

    #[ORM\Column(length: 80)]
    private ?string $prijmeni = null;

    #[ORM\Column(length: 150)]
    private ?string $email = null;

    #[ORM\Column(length: 20, nullable: true)]
    private ?string $telefon = null;

    #[ORM\Column(length: 50)]
    private ?string $pozice = null;

    // vztah N:1 - zamestnanec pracuje na jedne pobocce
    #[ORM\ManyToOne(targetEntity: Pobocka::class, inversedBy: 'zamestnanci')]
    #[ORM\JoinColumn(nullable: false)]
    private ?Pobocka $pobocka = null;

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getJmeno(): ?string
    {
        return $this->jmeno;
    }

    public function setJmeno(string $jmeno): self
    {
        $this->jmeno = $jmeno;
        return $this;
    }

    public function getPrijmeni(): ?string
    {
        return $this->prijmeni;
    }

    public function setPrijmeni(string $prijmeni): self
    {
        $this->prijmeni = $prijmeni;
        return $this;
    }

    public function getEmail(): ?string
    {
        return $this->email;
    }

    public function setEmail(string $email): self
    {
        $this->email = $email;
        return $this;
    }

    public function getTelefon(): ?string
    {
        return $this->telefon;
    }

    public function setTelefon(?string $telefon): void
    {
        $this->telefon = $telefon;
    }

    public function getPozice(): ?string
    {
        return $this->pozice;
    }

    public function setPozice(string $pozice): self
    {
        $this->pozice = $pozice;
        return $this;
    }

    public function getPobocka(): ?Pobocka
    {
        return $this->pobocka;
    }

    public function setPobocka(?Pobocka $pobocka): self
    {
        $this->pobocka = $pobocka;
        return $this;
    }
}
