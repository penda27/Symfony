<?php

namespace App\Controller;

use App\Entity\Departement;
use App\Repository\DepartementRepository;

class DepartementController
{
    private DepartementRepository $departementRepository;

    public function __construct(DepartementRepository $departementRepository)
    {
        $this->departementRepository = $departementRepository;
    }

    public function addDepartement(Departement $departement): bool
    {
        return $this->departementRepository->insert($departement);
    }

    public function getDepartements(): array
    {
        return $this->departementRepository->selectAll();
    }
}
