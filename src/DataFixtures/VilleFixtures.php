<?php

namespace App\DataFixtures;

use App\Entity\Ville;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class VilleFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $ville1 = new Ville();
        $ville1->setNom('Auray');
        $ville1->setCodePostal('56130');
        $this->addReference('ville1', $ville1);
        $manager->persist($ville1);

        $ville2 = new Ville();
        $ville2->setNom('Rennes');
        $ville2->setCodePostal('56130');
        $this->addReference('ville2', $ville2);
        $manager->persist($ville2);

        $ville3 = new Ville();
        $ville3->setNom('Lyon');
        $ville3->setCodePostal('56130');
        $this->addReference('ville3', $ville3);
        $manager->persist($ville3);

        $ville4 = new Ville();
        $ville4->setNom('La Roche Bernard');
        $ville4->setCodePostal('56130');
        $this->addReference('ville4', $ville4);
        $manager->persist($ville4);

        $ville5 = new Ville();
        $ville5->setNom('Auray');
        $ville5->setCodePostal('56130');
        $this->addReference('ville5', $ville5);
        $manager->persist($ville5);


        $manager->flush();
    }


}
