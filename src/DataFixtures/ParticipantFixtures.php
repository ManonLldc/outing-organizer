<?php

namespace App\DataFixtures;

use App\Entity\Campus;
use App\Entity\Participant;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;

class ParticipantFixtures extends Fixture
{

    public function __construct(UserPasswordHasherInterface $userPasswordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');
        $campus = $manager->getRepository(Campus::class)->findAll();

        for ($i = 0; $i < 10; $i++) {
            $participant = new Participant();
            $participant->setMail($faker->email);
            $password=$this->userPasswordHasher->hashPassword($participant,'123456');
            $participant->setPassword($password);
            $participant->setRoles(['ROLE_USER']);
            $participant->setNom($faker->lastName());
            $participant->setPrenom($faker->firstName());
            $participant->setTelephone($faker->phoneNumber());
            $participant->setCampus($this->getReference('campus', $campus[$i]));
            $participant->setActif($faker->boolean());
            $manager->persist($participant);



        }

        $manager->flush();
    }
    public function getDependencies():array
    {
        return [CampusFixtures::class];
    }

}
