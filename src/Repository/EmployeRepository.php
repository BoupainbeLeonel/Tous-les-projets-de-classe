<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Employe;

interface EmployeRepository
{
    public function findById(int $id): ?Employe;

    public function findAll(): array;

    public function save(Employe $employe): Employe;

    public function findByDepartement(int $departementId): array;
}