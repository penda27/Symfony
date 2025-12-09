<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use App\Repository\DepartementRepository;

final class DepartementController extends AbstractController
{
    public function __construct(private readonly DepartementRepository $repo)
    {
    }
    #[Route('/departements/list', name: 'app_departement', methods: ['GET'])]
    public function index(): Response
    {
        $departements=$this->repo->findAll();
        //Envoie une reponse au Navigateur
        return $this->render('departement/index.html.twig', [
            'departements' => $departements,
        ]);
    }
}
