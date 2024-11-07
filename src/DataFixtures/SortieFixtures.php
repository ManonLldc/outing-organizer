<?php

namespace App\DataFixtures;

use App\Entity\Campus;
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

        //ajouter des jours à la  date limite entre la date de créa et + 3 mois
        $sortie->setDateLimiteInscription(
            \DateTimeImmutable::createFromMutable(
                $faker->dateTimeBetween($sortie->getDateHeureDebut(), '+3 months')));

        $sortie->setNbInscriptionMax($faker->numberBetween(4,10));
        $sortie->setInfosSortie($faker->paragraph());
//        $sortie->addParticipant($faker->randomElement($participant));

        //boucle pour ajouter des particpants
        //Le nbr de participant sera entre 1 et le nbr max d'inscrit
        //init de la variable nbInscrit pour la 1ere entrée
        $nbInscritRandom = $faker->numberBetween(1,$sortie->getNbInscriptionMax());

        for ($j = 1; $j <= $nbInscritRandom; $j++) {
            $sortie->addParticipant($participant = $this->getReference('participant'.rand(1,20)));
            //reatribution d'un nbr random pour les boucles suivantes
            $nbInscritRandom=$faker->numberBetween(1,$sortie->getNbInscriptionMax());
        }


        $sortie->setOrganisateur($faker->randomElement($participant));


        $sortie->setCampus($faker->randomElement($campus));
        $sortie->setEtat($faker->randomElement($etat));
        $manager->persist($sortie);

    }

        $manager->flush();
    }
    public function getDependencies():array
    {
        return [CampusFixtures::class, EtatFixtures::class, ParticipantFixtures::class];
    }

}
