<?php

use App\Controller\DepartementController;
use App\Entity\Departement;
use App\Repository\Impl\DepartementRepositoryImpl;

require_once __DIR__ . '/../vendor/autoload.php';

$departementRepository = new DepartementRepositoryImpl();
$departementController = new DepartementController($departementRepository);

// On ajoute 10 départements
for ($i = 0; $i < 10; $i++) {
    $departement = new Departement("Name" . $i);
    $departement->setId($i);
    $departementController->addDepartement($departement);
}

// 🔹 ICI : on récupère la liste depuis le contrôleur
$departements = $departementController->getDepartements();

// Et on les affiche
foreach ($departements as $value) {
    echo "<p>$value</p>";
}
