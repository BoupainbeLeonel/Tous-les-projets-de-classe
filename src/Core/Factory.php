<?php

declare(strict_types=1);

namespace App\Core;

use App\Repository\DepartementRepository;
use App\Repository\EmployeRepository;
use App\Repository\Memory\MemoryDepartementRepository;
use App\Repository\Memory\MemoryEmployeRepository;
use App\Service\DepartementService;
use App\Service\EmployeService;
use App\Service\Impl\DepartementServiceImpl;
use App\Service\Impl\EmployeServiceImpl;

class Factory
{
    private static ?DepartementRepository $departementRepository = null;
    private static ?EmployeRepository $employeRepository = null;

    private static ?DepartementService $departementService = null;
    private static ?EmployeService $employeService = null;

    private static function getDepartementRepository(): DepartementRepository
    {
        if (self::$departementRepository === null) {
            self::$departementRepository = new MemoryDepartementRepository();
        }
        return self::$departementRepository;
    }

    private static function getEmployeRepository(): EmployeRepository
    {
        if (self::$employeRepository === null) {
            self::$employeRepository = new MemoryEmployeRepository();
        }
        return self::$employeRepository;
    }

    public static function getDepartementService(): DepartementService
    {
        if (self::$departementService === null) {
            self::$departementService = new DepartementServiceImpl(
                self::getDepartementRepository()
            );
        }
        return self::$departementService;
    }

    public static function getEmployeService(): EmployeService
    {
        if (self::$employeService === null) {
            self::$employeService = new EmployeServiceImpl(
                self::getEmployeRepository(),
                self::getDepartementRepository()
            );
        }
        return self::$employeService;
    }
}