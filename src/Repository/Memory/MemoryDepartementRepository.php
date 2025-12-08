<?php

declare(strict_types=1);

namespace App\Repository\Memory;

use App\Entity\Departement;
use App\Repository\DepartementRepository;

class MemoryDepartementRepository implements DepartementRepository
{
    private static array $departements = [];
    private static int $nextId = 1;

    public function findById(int $id): ?Departement
    {
        return self::$departements[$id] ?? null;
    }

    public function findAll(): array
    {
        return self::$departements;
    }

    public function save(Departement $departement): Departement
    {
        $reflection = new \ReflectionClass(Departement::class);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $currentId = $idProperty->getValue($departement);
        
        if ($currentId === 0) {
            $newId = self::$nextId++;
            
            $newDepartement = new Departement($newId, $departement->getNom());
            self::$departements[$newId] = $newDepartement;
            return $newDepartement;
        } else {
            self::$departements[$currentId] = $departement;
            return $departement;
        }
    }
}