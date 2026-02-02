<?php

namespace App\Entity;

use App\Repository\GroupeRepository;
use Doctrine\ORM\Mapping as ORM;

#[ORM\Entity(repositoryClass: GroupeRepository::class)]
class Groupe
{
    #[ORM\Id]
    #[ORM\GeneratedValue]
    #[ORM\Column]
    private ?int $id = null;

      #[ORM\Column(length: 255)]
    private ?string $nom = null;

    #[ORM\Column(length: 100)]
    private ?string $origine = null;

    #[ORM\Column(length: 100)]
    private ?string $ville = null;

    #[ORM\Column(nullable: true)]
    private ?int $anneeDebut = null;


    #[ORM\Column(nullable: true)]
    private ?int $anneeSeparation = null;


    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $fondateurs = null;


    #[ORM\Column(nullable: true)]
    private ?int $nombreMembres = null;


    #[ORM\Column(length: 100, nullable: true)]
    private ?string $courantMusical = null;


    #[ORM\Column(type: 'text', nullable: true)]
    private ?string $presentation = null;


    // ===== GETTERS & SETTERS =====
    public function getId(): ?int
    {
    return $this->id;
    }

    public function getNom(): ?string
    {
    return $this->nom;
    }

    public function setNom(string $nom): self
    {
    $this->nom = $nom;
    return $this;
    }
    public function getOrigine(): ?string
    {
    return $this->origine;
    }
    public function setOrigine(string $origine): self
    {
    $this->origine = $origine;
    return $this;
    }

    public function getVille(): ?string
    {
    return $this->ville;
    }

    public function setVille(string $ville): self
    {
    $this->ville = $ville;
    return $this;
    }
    public function getAnneeDebut(): ?int
    {
    return $this->anneeDebut;
    }


    public function setAnneeDebut(?int $anneeDebut): self
    {
    $this->anneeDebut = $anneeDebut;
    return $this;
    }


    public function getAnneeSeparation(): ?int
    {
    return $this->anneeSeparation;
    }


    public function setAnneeSeparation(?int $anneeSeparation): self
    {
    $this->anneeSeparation = $anneeSeparation;
    return $this;
    }


    public function getFondateurs(): ?string
    {
    return $this->fondateurs;
    }


    public function setFondateurs(?string $fondateurs): self
    {
    $this->fondateurs = $fondateurs;
    return $this;
    }


    public function getNombreMembres(): ?int
    {
    return $this->nombreMembres;
    }   


    public function setNombreMembres(?int $nombreMembres): self
    {
    $this->nombreMembres = $nombreMembres;
    return $this;
    }


    public function getCourantMusical(): ?string
    {   
    return $this->courantMusical;
    }
    public function setCourantMusical(?string $courantMusical): self
    {
        $this->courantMusical = $courantMusical;
        return $this;
    }
    
}
