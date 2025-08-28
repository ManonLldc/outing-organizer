<?php

namespace App\DataFixtures;

use App\Entity\Campus;
use App\Entity\Etat;
use App\Entity\Lieu;
use App\Entity\Participant;
use App\Entity\Sortie;
use Doctrine\Bundle\FixturesBundle\Fixture;
use Doctrine\Common\DataFixtures\DependentFixtureInterface;
use Doctrine\Persistence\ObjectManager;
use phpDocumentor\Reflection\Types\This;

class SortieFixtures extends Fixture implements DependentFixtureInterface
{
    /**
     * Charge les données fictives pour les sorties.
     *
     * Cette méthode génère 50 sorties avec des informations aléatoires pour des tests. Certaines sorties ont des configurations spéciales,
     * comme une sortie "En cours" ou "En création". Les participants et l'organisateur sont également assignés à chaque sortie.
     *
     * Les données de chaque sortie comprennent :
     * - Le nom de la sortie
     * - La date et l'heure de début
     * - La durée de la sortie
     * - La date limite d'inscription
     * - Le nombre maximal d'inscriptions
     * - L'état de la sortie
     * - Le lieu de la sortie
     *
     * @param ObjectManager $manager Le gestionnaire d'objets pour persister les entités.
     *
     * @return void
     */
    public function load(ObjectManager $manager): void
    {
        $faker = \Faker\Factory::create('fr_FR');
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
            // Pour test d'une sortie sans inscrits 
            if ($i === 2) {
                $nbInscritRandom = 0;
            } else {
                $nbInscritRandom = $faker->numberBetween(2, $sortie->getNbInscriptionMax());
            }
            for ($j = 1; $j <= $nbInscritRandom; $j++) {
                $sortie->addParticipant($this->getReference('participant' . rand(1, 20), Participant ::class));
            }

            $sortie->setOrganisateur($this->getReference('participant' . rand(1, 20), Participant ::class));
            $sortie->setCampus($this->getReference('campus' . rand(1, 4), Campus ::class));
            $sortie->setEtat($this->getReference('etat' . rand(1, 7), Etat ::class));
            $sortie->setLieu($this->getReference('lieu' . rand(1, 10), Lieu ::class));
            $manager->persist($sortie);

        }

        $manager->flush();
    }

    public function getDependencies(): array
    {
        return [CampusFixtures::class, EtatFixtures::class, ParticipantFixtures::class];
    }

}
