<?php

namespace App\DataFixtures;

use App\Entity\Ville;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class VilleFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $ville = new Ville();
        $ville->setNom('Auray');
        $ville->setCodePostal('56130');
        $manager->persist($ville);

        $faker = \Faker\Factory::create('fr_FR');

        for ($i = 0; $i < 10; $i++) {
            $ville1 = new Ville();
            $ville1->setNom($faker->name);
            $ville1->setCodePostal($faker->postcode);
            $manager->persist($ville1);
        }
        $manager->flush();
    }
}
