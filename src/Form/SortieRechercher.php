<?php

namespace App\Form;

use App\Entity\Campus;
use DateTimeImmutable;
use phpDocumentor\Reflection\Types\Boolean;


class SortieRechercher
{

private ?string $nom = null;
private ?DateTimeImmutable $dateDebutRecherche = null;
private ?DateTimeImmutable $dateFinRecherche = null;
private ?bool $organisateur = null;
private ?bool $inscrit = null;
private ?Campus $campus = null;
private ?bool $passees = null;
private ?bool $nonInscrit = null;



    public function getNonInscrit(): ?bool
    {
        return $this->nonInscrit;
    }

    public function setNonInscrit(?bool $nonInscrit): void
    {
        $this->nonInscrit = $nonInscrit;
    }

    public function getNom(): ?string
    {
        return $this->nom;
    }

    public function setNom(?string $nom): void
    {
        $this->nom = $nom;
    }

    public function getDateDebutRecherche(): ?DateTimeImmutable
    {
        return $this->dateDebutRecherche;
    }

    public function setDateDebutRecherche(?DateTimeImmutable $dateDebutRecherche): void
    {
        $this->dateDebutRecherche = $dateDebutRecherche;
    }

    public function getDateFinRecherche(): ?DateTimeImmutable
    {
        return $this->dateFinRecherche;
    }

    public function setDateFinRecherche(?DateTimeImmutable $dateFinRecherche): void
    {
        $this->dateFinRecherche = $dateFinRecherche;
    }

    public function getOrganisateur(): ?bool
    {
        return $this->organisateur;
    }

    public function setOrganisateur(?bool $organisateur): void
    {
        $this->organisateur = $organisateur;
    }

    public function getInscrit(): ?bool
    {
        return $this->inscrit;
    }

    public function setInscrit(?bool $inscrit): void
    {
        $this->inscrit = $inscrit;
    }

    public function getCampus(): ?Campus
    {
        return $this->campus;
    }

    public function setCampus(?Campus $campus): void
    {
        $this->campus = $campus;
    }

    public function getPassees(): ?bool
    {
        return $this->passees;
    }

    public function setPassees(?bool $passees): void
    {
        $this->passees = $passees;
    }

    /**
     * Constructeur vide
     */
    public function __construct()
    {
    }


}