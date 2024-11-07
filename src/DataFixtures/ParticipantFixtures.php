<?php

namespace App\DataFixtures;

use App\Entity\Campus;
use App\Entity\Participant;
use App\Entity\Sortie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class ParticipantFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');
        $sortie = $manager->getRepository(Sortie::class)->findAll();
        $campus = $manager->getRepository(Campus::class)->findAll();

        for ($i = 0; $i < 10; $i++) {
            $participant = new Participant();
            $participant->setMail($faker->email);
            $password=$this->userPasswordHasher->hashPassword($participant,'123456');
            $participant->setPassword($password);
            $participant->setNom($faker->lastName());
            $participant->setPrenom($faker->firstName());
            $participant->setTelephone($faker->phoneNumber());
            $participant->addSortie($faker->randomElement($sortie));
            $participant->setCampus($faker->randomElement($campus));
            $participant->setActif(1);
            $manager->persist($participant);



        }

        $manager->flush();
    }
    public function getDependencies():array
    {
        return [SortieFixtures::class, CampusFixtures::class];
    }
}
