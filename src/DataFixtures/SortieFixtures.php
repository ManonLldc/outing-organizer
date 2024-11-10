<?php

namespace App\DataFixtures;

use App\Entity\Campus;
use App\Entity\Etat;
use App\Entity\Participant;
use App\Entity\Sortie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use phpDocumentor\Reflection\Types\This;

class SortieFixtures extends Fixture implements DependentFixtureInterface
{
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');

        $Interval2Mois = new \DateInterval('P2M');

        for ($i = 1; $i <= 50; $i++) {

            $sortie = new Sortie();
            $sortie->setNom($faker->name);
            $sortie->setDateHeureDebut(
                \DateTimeImmutable::createFromMutable(
                    $faker->dateTimeBetween('-1 year', '+10 week')));
            $sortie->setDuree($faker->randomNumber(2));

            $dateDebutString = $sortie->getDateHeureDebut()->format('Y-m-d H:i:s');
            $dateDebutStringMoins2Mois = $sortie->getDateHeureDebut()->sub($Interval2Mois)->format('Y-m-d H:i:s');

            //ajouter des jours à la date limite entre la date de créa et + 3 mois
            $sortie->setDateLimiteInscription(
                \DateTimeImmutable::createFromMutable(
                    $faker->dateTimeBetween($dateDebutStringMoins2Mois, $dateDebutString)));

            $sortie->setNbInscriptionMax($faker->numberBetween(0, 10));
            $sortie->setInfosSortie($faker->paragraph());
            $nbInscritRandom = $faker->numberBetween(1, $sortie->getNbInscriptionMax());

            for ($j = 1; $j <= $nbInscritRandom; $j++) {
                $sortie->addParticipant($this->getReference('participant' . rand(1, 20)));
                //reatribution d'un nbr random pour les boucles suivantes
                $nbInscritRandom = $faker->numberBetween(1, $sortie->getNbInscriptionMax());
            }


            $sortie->setOrganisateur($this->getReference('participant' . rand(1, 20)));
            $sortie->setCampus($this->getReference('campus' . rand(1, 3)));
            $sortie->setEtat($this->getReference('etat' . rand(1, 7)));
            $sortie->setLieu($this->getReference('lieu' . rand(1, 10)));
            $manager->persist($sortie);

        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [CampusFixtures::class, EtatFixtures::class, ParticipantFixtures::class];
    }

}
