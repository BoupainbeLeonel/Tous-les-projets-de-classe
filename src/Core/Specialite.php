<?php

declare(strict_types=1);

namespace App\Core;

enum Specialite: string
{
    case FULLSTACK = 'FullStack';
    case BACKEND = 'Back-End';
    case FRONTEND = 'Front-End';
}