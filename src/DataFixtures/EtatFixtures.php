<?php

namespace App\DataFixtures;

use App\Entity\Etat;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class EtatFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
       $etat1 = new Etat();
       $etat1->setLibelle('En création');
       $manager->persist($etat1);

        $etat2 = new Etat();
        $etat2->setLibelle('En cours');
        $manager->persist($etat2);

        $etat3 = new Etat();
        $etat3->setLibelle('Fermé');
        $manager->persist($etat3);

        $etat4 = new Etat();
        $etat4->setLibelle('Ouvert');
        $manager->persist($etat4);


        $manager->flush();
    }
}
