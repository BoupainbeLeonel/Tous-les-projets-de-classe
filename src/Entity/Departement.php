<?php

declare(strict_types=1);

namespace App\Entity;

class Departement
{
    private array $employes = [];

    public function __construct(
        private readonly int $id,
        private readonly string $nom
    ) {}

    public function getId(): int
    {
        return $this->id;
    }

    public function getNom(): string
    {
        return $this->nom;
    }

    public function getEmployes(): array
    {
        return $this->employes;
    }

    public function addEmploye(Employe $employe): void
    {
        $this->employes[] = $employe;
    }
}