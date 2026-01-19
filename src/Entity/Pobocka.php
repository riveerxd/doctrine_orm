<?php

namespace App\Entity;

use App\Repository\PobockaRepository;
use Doctrine\Common\Collections\ArrayCollection;
use Doctrine\Common\Collections\Collection;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: PobockaRepository::class)]
#[ORM\Table(name: 'pobocka')]
class Pobocka
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 20)]
    private ?string $cislo_popisne = null;

    #[ORM\Column(length: 100)]
    private ?string $ulice = null;

    #[ORM\Column(length: 100)]
    private ?string $mesto = null;

    #[ORM\Column(length: 3)]
    private ?string $kod_zeme = null;

    #[ORM\Column(length: 150, nullable: true)]
    private ?string $jmeno_vedouciho = null;

    #[ORM\OneToMany(targetEntity: Zamestnanec::class, mappedBy: 'pobocka')]
    private Collection $zamestnanci;

    public function __construct()
    {
        $this->zamestnanci = new ArrayCollection();
    }

    public function getId(): ?int
    {
        return $this->id;
    }

    public function getCisloPopisne(): ?string
    {
        return $this->cislo_popisne;
    }

    public function setCisloPopisne(string $cislo_popisne): self
    {
        $this->cislo_popisne = $cislo_popisne;
        return $this;
    }

    public function getUlice(): ?string
    {
        return $this->ulice;
    }

    public function setUlice(string $ulice): self
    {
        $this->ulice = $ulice;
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

    public function getKodZeme(): ?string
    {
        return $this->kod_zeme;
    }

    public function setKodZeme(string $kod_zeme): self
    {
        $this->kod_zeme = $kod_zeme;
        return $this;
    }

    public function getJmenoVedouciho(): ?string
    {
        return $this->jmeno_vedouciho;
    }

    public function setJmenoVedouciho(?string $jmeno_vedouciho): self
    {
        $this->jmeno_vedouciho = $jmeno_vedouciho;
        return $this;
    }

    public function getZamestnanci(): Collection
    {
        return $this->zamestnanci;
    }

    public function addZamestnanec(Zamestnanec $zamestnanec): self
    {
        if (!$this->zamestnanci->contains($zamestnanec)) {
            $this->zamestnanci->add($zamestnanec);
            $zamestnanec->setPobocka($this);
        }
        return $this;
    }

    public function removeZamestnanec(Zamestnanec $zamestnanec): self
    {
        if ($this->zamestnanci->removeElement($zamestnanec)) {
            // set the owning side to null
            if ($zamestnanec->getPobocka() === $this) {
                $zamestnanec->setPobocka(null);
            }
        }
        return $this;
    }
}
