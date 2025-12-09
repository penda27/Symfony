<?php

namespace App\DataFixtures;

use App\Entity\Departement;
use App\Entity\Employe;
use App\Repository\DepartementRepository;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\ORM\EntityManager;
use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ObjectManager;
use Dom\Entity;

class AppFixtures extends Fixture
{
   
    public function __construct(   private readonly EntityManagerInterface $em,
                                   private readonly DepartementRepository $repo)
    {
        
    }
    public function load(ObjectManager $manager): void
    {
        for ($i = 1; $i <= 10; $i++) {
            $departement = new Departement();
            $departement->setName('Departement ' . $i);
            $departement->setCreateAt(new \DateTimeImmutable());
            $departement->setIsActive(true);
            $this->em->persist($departement);
        }
        $this->em->flush();
        $departements=$this->repo->findAll();
        foreach($departements as $departement){
            for($i=1; $i<=10; $i++){
                $employe=new Employe();
                $employe->setName('Employe $'.$i.'-'.$departement->getName());
                $employe->setCreateAt(new \DateTimeImmutable());
                $employe->setIsActive(true);
                $employe->setDepartement($departement);
                $this->em->persist($employe);
            }
        
        }
        $this->em->flush();
    }
}