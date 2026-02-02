<?php

namespace App\Entity;

use App\Repository\SalleRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: SalleRepository::class)]
class Salle
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

    #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 255)]
    private ?string $ville = null;

    #[ORM\Column]
    private ?int $capacite = null;

    public function getId(): ?int
    {
        return $this->id;
    }
    public function getNom(): ?string 
    { return $this->nom; 
    }
    public function setNom(?string $nom): self 
    { 
        $this->nom = $nom; 
        return $this; 
    }

    public function getVille(): ?string
    { 
        return $this->ville; 
    }
    public function setVille(?string $ville): self 
    { 
        $this->ville = $ville; 
        return $this; 
    }

    public function getCapacite(): ?int
    { 
        return $this->capacite; 
    }
    public function setCapacite(?int $capacite): self 
    { 
        $this->capacite = $capacite; 
        return $this; 
    }
}
