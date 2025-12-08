<?php

declare(strict_types=1);

namespace App\Service\Impl;

use App\Entity\Departement;
use App\Repository\DepartementRepository;
use App\Service\DepartementService;

class DepartementServiceImpl implements DepartementService
{
    private DepartementRepository $departementRepository;

    public function __construct(DepartementRepository $departementRepository)
    {
        $this->departementRepository = $departementRepository;
    }

    public function creerDepartement(string $nom): Departement
    {
        $nouveauDepartement = new Departement(0, $nom);
        return $this->departementRepository->save($nouveauDepartement);
    }

    public function listerTousLesDepartements(): array
    {
        return $this->departementRepository->findAll();
    }

    public function trouverDepartementParId(int $id): ?Departement
    {
        return $this->departementRepository->findById($id);
    }
}