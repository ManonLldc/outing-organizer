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

        // 'P2M' signifie que l'on parle d'une période (P) de deux mois (2M)
        // À noter que pour les valeurs en dessous du jour, il faut ajouter (T) pour Time [ex : 'P1YT5M' pour 1 an et 5 minutes]
        $Interval2Mois = new \DateInterval('P2M');

        for ($i = 1; $i <= 50; $i++) {

            $sortie = new Sortie();
            $sortie->setNom($faker->realText(50));

            // Test pour cas d'une activité "En cours" et "En création"
            if ($i === 1 ) {
                $sortie->setDateHeureDebut(new \DateTimeImmutable("-1 minute"));

            } elseif ($i === 2 ) {
                $sortie->setDateHeureDebut(new \DateTimeImmutable("+5 weeks"));

            } else {

                $sortie->setDateHeureDebut(
                    \DateTimeImmutable::createFromMutable(
                        $faker->dateTimeBetween('-3 months', '+10 weeks')));
            }

            $sortie->setDuree($faker->randomNumber(2));

            $dateDebutString = $sortie->getDateHeureDebut()->format('Y-m-d H:i:s');
            $dateDebutStringMoins2Mois = $sortie->getDateHeureDebut()->sub($Interval2Mois)->format('Y-m-d H:i:s');

            // La date limite d'inscription est générée entre la date de début et 2 mois avant la date de début
            $sortie->setDateLimiteInscription(
                \DateTimeImmutable::createFromMutable(
                    $faker->dateTimeBetween($dateDebutStringMoins2Mois, $dateDebutString)));

            $sortie->setNbInscriptionMax($faker->numberBetween(0, 10));
            $sortie->setInfosSortie($faker->paragraph());

            // Pour test d'une sortie sans inscrits → potentiels états "En création"
            if ($i === 2) {
                $nbInscritRandom = 0;
            } else {
                $nbInscritRandom = $faker->numberBetween(2, $sortie->getNbInscriptionMax());
            }

            for ($j = 1; $j <= $nbInscritRandom; $j++) {
                $sortie->addParticipant($this->getReference('participant' . rand(1, 20)));
            }


            $sortie->setOrganisateur($this->getReference('participant' . rand(1, 20)));
            $sortie->setCampus($this->getReference('campus' . rand(1, 4)));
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
