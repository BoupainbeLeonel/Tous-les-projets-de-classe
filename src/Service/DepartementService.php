<?php

declare(strict_types=1);

namespace App\Service;

use App\Entity\Departement;

interface DepartementService
{
    public function creerDepartement(string $nom): Departement;

    public function listerTousLesDepartements(): array;

    public function trouverDepartementParId(int $id): ?Departement;
}