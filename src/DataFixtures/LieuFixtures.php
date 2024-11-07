<?php

namespace App\DataFixtures;

use App\Entity\Lieu;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class LieuFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');

       for ($i = 1; $i <= 10; $i++) {
           $lieu= new Lieu();
           $lieu->setNom($faker->name);
           $lieu->setRue($faker->streetAddress);
           $lieu->setLatitude($faker->latitude);
           $lieu->setLongitude($faker->longitude);
           $manager->persist($lieu);
       }

        $manager->flush();
    }
}
