<?php

namespace App\DataFixtures;

use App\Entity\Etat;
use App\Entity\Participant;
use App\Entity\Sortie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Persistence\ObjectManager;

class SortieFixtures extends Fixture
{
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');
        $participant = $manager->getRepository(Participant::class)->findAll();
        $campus = $manager->getRepository(Campus::class)->findAll();
        $etat = $manager->getRepository(Etat::class)->findAll();

    for ($i = 1; $i <= 10; $i++) {
        $sortie = new Sortie();
        $sortie->setNom($faker->name);
        $sortie->setDateHeureDebut($faker->dateTime->format('d/m/Y'));
        $sortie->setDuree($faker->randomNumber(2));
        //ajouter des jour à la  date limite
        $sortie->setDateCreated(date_create(date('d-m-Y')));
        $sortie->setNbInscriptionMax($faker->randomNumber(10));
        $sortie->setInfosSortie($faker->paragraph());
        $sortie->setParticipants($faker->randomElement($participant));
        $sortie->setOrganisateur($faker->randomElement($participant));
        $sortie->setCampus($faker->randomElement($campus));
        $sortie->setEtat($faker->randomElement($etat));
        $manager->persist($sortie);

    }

        $manager->flush();
    }
    public function getDependencies():array
    {
        return [ParticipantFixtures::class, CampusFixtures::class, EtatFixtures::class];
    }
}
