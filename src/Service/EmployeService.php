<?php

declare(strict_types=1);

namespace App\Service;

use App\Core\Specialite;
use App\Entity\Employe;

interface EmployeService
{
    public function creerEmploye(
        string $nom,
        string $tel,
        float $salaire,
        Specialite $specialite,
        int $departementId
    ): Employe;

    public function listerEmployesParDepartement(int $departementId): array;
}