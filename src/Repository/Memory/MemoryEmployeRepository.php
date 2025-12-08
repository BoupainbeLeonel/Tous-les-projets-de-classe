<?php

declare(strict_types=1);

namespace App\Repository\Memory;

use App\Entity\Employe;
use App\Repository\EmployeRepository;

class MemoryEmployeRepository implements EmployeRepository
{
    private static array $employes = [];
    private static int $nextId = 1;

    public function findById(int $id): ?Employe
    {
        return self::$employes[$id] ?? null;
    }

    public function findAll(): array
    {
        return self::$employes;
    }

    public function save(Employe $employe): Employe
    {
        $reflection = new \ReflectionClass(Employe::class);
        $idProperty = $reflection->getProperty('id');
        $idProperty->setAccessible(true);
        $currentId = $idProperty->getValue($employe);

        if ($currentId === 0) {
            $newId = self::$nextId++;
            
            $newEmploye = new Employe(
                $newId,
                $employe->getNom(),
                $employe->getTel(),
                $employe->getSalaire(),
                $employe->getSpecialite(),
                $employe->getDepartement()
            );

            self::$employes[$newId] = $newEmploye;
            return $newEmploye;
        } else {
            self::$employes[$currentId] = $employe;
            return $employe;
        }
    }

    public function findByDepartement(int $departementId): array
    {
        $result = [];
        foreach (self::$employes as $employe) {
            if ($employe->getDepartement()->getId() === $departementId) {
                $result[] = $employe;
            }
        }
        return $result;
    }
}