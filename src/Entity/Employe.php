<?php

declare(strict_types=1);

namespace App\Entity;

use App\Core\Specialite;

class Employe
{
    public function __construct(
        private readonly int $id,
        private string $nom,
        private string $tel,
        private float $salaire,
        private Specialite $specialite,
        private Departement $departement
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getTel(): string
    {
        return $this->tel;
    }

    public function getSalaire(): float
    {
        return $this->salaire;
    }

    public function getSpecialite(): Specialite
    {
        return $this->specialite;
    }

    public function getDepartement(): Departement
    {
        return $this->departement;
    }

    public function setNom(string $nom): void
    {
        $this->nom = $nom;
    }

    public function setTel(string $tel): void
    {
        $this->tel = $tel;
    }

    public function setSalaire(float $salaire): void
    {
        $this->salaire = $salaire;
    }

    public function setSpecialite(Specialite $specialite): void
    {
        $this->specialite = $specialite;
    }

    public function setDepartement(Departement $departement): void
    {
        $this->departement = $departement;
    }
}