<?php

namespace App\DataFixtures;

use App\Entity\Lieu;
use App\Entity\Ville;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;

class LieuFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');
        $ville = $manager->getRepository(Ville::class)->findAll();

       for ($i = 1; $i <= 10; $i++) {
           $lieu= new Lieu();
           $lieu->setNom($faker->name);
           $lieu->setRue($faker->streetAddress);
           $lieu->setLatitude($faker->latitude);
           $lieu->setLongitude($faker->longitude);
           $this->addReference('lieu'.$i, $lieu);
           $lieu->setVille($this->getReference('ville'.rand(1,5), Ville::class));
           $manager->persist($lieu);
       }

        $manager->flush();
    }
    public function getDependencies():array
    {
        return [VilleFixtures::class];
    }
}
