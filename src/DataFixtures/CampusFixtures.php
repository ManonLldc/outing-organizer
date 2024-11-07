<?php

namespace App\DataFixtures;

use App\Entity\Campus;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class CampusFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');


            $campus = new Campus();
            $campus->setNom('Rennes');
            $manager->persist($campus);

            $campus1 = new Campus();
            $campus1->setNom('Nantes');
            $manager->persist($campus1);

            $campus2 = new Campus();
            $campus2->setNom('Niort');
            $manager->persist($campus1);

            $campus3 = new Campus();
            $campus3->setNom('Quimper');
            $manager->persist($campus1);





        $manager->flush();
    }
}
