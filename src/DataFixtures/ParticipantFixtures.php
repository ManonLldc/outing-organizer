<?php

namespace App\DataFixtures;

use App\Entity\Campus;
use App\Entity\Participant;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use Symfony\Component\PasswordHasher\Hasher\UserPasswordHasherInterface;


class ParticipantFixtures extends Fixture implements DependentFixtureInterface
{

    public function __construct(private readonly UserPasswordHasherInterface $userPasswordHasher)
    {
    }

    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');



        for ($i = 0; $i <= 20; $i++) {
            $participant = new Participant();
            $participant->setPseudo($faker->userName());
            $participant->setMail('user'.$i.'@mail.com');
            $password=$this->userPasswordHasher->hashPassword($participant,'123456');
            $participant->setPassword($password);
            $participant->setRoles(['ROLE_USER']);
            $participant->setNom($faker->lastName());
            $participant->setPrenom($faker->firstName());
            $participant->setTelephone($faker->phoneNumber());
            $participant->setCampus($this->getReference('campus'.rand(1,4), Campus::class));
            $participant->setActif($faker->boolean());
            $this->addReference('participant'.$i, $participant);
            $manager->persist($participant);



        }

        $manager->flush();
    }
    public function getDependencies():array
    {
        return [CampusFixtures::class];
    }

}
