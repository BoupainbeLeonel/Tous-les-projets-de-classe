<?php

declare(strict_types=1);

namespace App\Repository;

use App\Entity\Departement;

interface DepartementRepository
{
    public function findById(int $id): ?Departement;

    public function findAll(): array;

    public function save(Departement $departement): Departement;
}