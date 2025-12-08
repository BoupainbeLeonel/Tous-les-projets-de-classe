<?php

declare(strict_types=1);

namespace App\Service\Impl;

use App\Core\Specialite;
use App\Entity\Employe;
use App\Repository\EmployeRepository;
use App\Repository\DepartementRepository;
use App\Service\EmployeService;

class EmployeServiceImpl implements EmployeService
{
    private EmployeRepository $employeRepository;
    private DepartementRepository $departementRepository;

    public function __construct(
        EmployeRepository $employeRepository,
        DepartementRepository $departementRepository
    ) {
        $this->employeRepository = $employeRepository;
        $this->departementRepository = $departementRepository;
    }

    public function creerEmploye(
        string $nom,
        string $tel,
        float $salaire,
        Specialite $specialite,
        int $departementId
    ): Employe {
        $departement = $this->departementRepository->findById($departementId);

        if ($departement === null) {
            throw new \Exception("Le département avec l'ID $departementId n'existe pas.");
        }

        $nouvelEmploye = new Employe(
            0,
            $nom,
            $tel,
            $salaire,
            $specialite,
            $departement
        );

        $nouvelEmploye = $this->employeRepository->save($nouvelEmploye);

        $departement->addEmploye($nouvelEmploye);

        return $nouvelEmploye;
    }

    public function listerEmployesParDepartement(int $departementId): array
    {
        $departement = $this->departementRepository->findById($departementId);

        if ($departement === null) {
            throw new \Exception("Le département avec l'ID $departementId n'existe pas.");
        }

        return $this->employeRepository->findByDepartement($departementId);
    }
}