<?php

namespace App\Repository\Impl;

use App\Entity\Departement;
use App\Repository\DepartementRepository;

class DepartementRepositoryImpl implements DepartementRepository
{
    private array $departements = [];

    public function insert(Departement $departement): bool
    {
        $this->departements[] = $departement;
        return true;
    }

    public function selectAll(): array
    {
        return $this->departements;
    }
}
