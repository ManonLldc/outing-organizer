<?php

namespace App\Service;

use App\Repository\EtatRepository;
use App\Repository\SortieRepository;
use Doctrine\ORM\EntityManagerInterface;


class SortieService
{
    private SortieRepository $sortieRepository;
    private EtatRepository $etatRepository;
    private EntityManagerInterface $em;

    public function __construct(SortieRepository $sortieRepository, EtatRepository $etatRepository, EntityManagerInterface $entityManager)
    {
        $this->sortieRepository = $sortieRepository;
        $this->etatRepository = $etatRepository;
        $this->em = $entityManager;
    }

    /**
     * @return void
     */
    public function mettreAJourEtatSorties(): void
    {
        // On récupère toutes les sorties et tout les états
        // TODO : Factoriser avec la route "app_sorties" ?
        $sorties = $this->sortieRepository->findAll();
        $etats = $this->etatRepository->findAll();

        // On parcourt le tableau d'états et on récupère ceux qui nous intéressent
        foreach ($etats as $etat) {
            switch ($etat->getLibelle()) {
                case 'En création':
                    $etatEnCreation = $etat;
                    break;
                case 'Activité en cours':
                    $etatEnCours = $etat;
                    break;
                case 'Passée':
                    $etatPassee = $etat;
                    break;
                case 'Ouvert':
                    $etatOuvert = $etat;
                    break;
                case 'Cloturée':
                    $etatCloturee = $etat;
                    break;
                case 'Historisée':
                    $etatHistorisee = $etat;
                    break;
            }
        }

        $dateDuJour = new \DateTime('now');

//         TODO tester si ça marche : persist($sortie) utilisé plusieurs fois, toutes les sorties seront-elles mises à jour ?
        foreach ($sorties as $sortie) {
            $nom = $sortie->getNom();
//            $id = $sortie->getId();
//            $debut = $sortie->getDateHeureDebut();
            $dureeInt = $sortie->getDuree();
//            $nbPart = $sortie->getParticipants()->count();
            dump($nom);
//            dump($dateDuJour);
//            dump($sortie->getDateHeureDebut());

            // Si la date de limite d'inscription est supérieure à la date de début, alors la date limite d'inscription est fixée à la date de début
            if ($sortie->getDateLimiteInscription() > $sortie->getDateHeureDebut()) {

                $sortie->setDateLimiteInscription($sortie->getDateHeureDebut());
                $this->em->persist($sortie);
            }

            // On ne fait des traitements que si l'état n'est pas "Annulée"
            if ($sortie->getEtat()->getLibelle() != 'Annulée') {

                // Si la date de début est dépassée, trois cas possibles
                if ($dateDuJour >= $sortie->getDateHeureDebut()) {
//                    dump('Date de début dépassée');
//                    $finString = 'PT'."$dureeInt".'M';
//                    dump($finString);
//                    $dateFin = $sortie->getDateHeureDebut()->add(new \DateInterval($finString));
//                    dump($dateFin);

                    // Si la date de début est dépassée depuis plus d'un mois → l'état passe à 'Historisée'
                    if ($dateDuJour >= $sortie->getDateHeureDebut()->add(new \DateInterval('P1M'))) {

                        $sortie->setEtat($etatHistorisee);
                        $this->em->persist($sortie);
                        dump('Date dépassée depuis plus d\'un mois');

                    // Sinon, si l'activité est terminée, mais depuis moins d'un mois → l'état passe à 'Passée'
                    } elseif ($dateDuJour >= $sortie->getDateHeureDebut()->add(new \DateInterval('PT'."$dureeInt".'M'))) {

                        $sortie->setEtat($etatPassee);
                        $this->em->persist($sortie);
                        dump('Date dépassée depuis moins d\'un mois');

                    // Sinon → l'activité est en cours
                    } else {

                        $sortie->setEtat($etatEnCours);
                        $this->em->persist($sortie);
                        dump('Date dépassée depuis moins de temps que la durée de l\'activité');
                    }

                    // Içi ça signifie que la date de début n'est pas dépassée
                } else {
//                    dump('Date de début qui n\'est pas dépassée');

                    // Avant de poursuivre, si l'état n'est ni "En création", ni "Ouvert", ni "Cloturé", on est dans un état incohérent → l'état passe à 'En Création'
                    if ($sortie->getEtat()->getLibelle() != 'En création' && $sortie->getEtat()->getLibelle() != 'Ouvert' && $sortie->getEtat()->getLibelle() != 'Cloturée') {

                    $sortie->setEtat($etatEnCreation);
                    $this->em->persist($sortie);
                    }

                    // S'il y a des participants inscrits, l'état ne peut pas être 'En création' → passage à 'Ouvert'
                    if ($sortie->getParticipants()->count() > 0
                        && $sortie->getEtat()->getLibelle() === 'En création') {

                        $sortie->setEtat($etatOuvert);
                        $this->em->persist($sortie);
                        dump('date de début non dépasée, il y a des gens inscrits et l\'état est "En création" ce qui n\'est pas cohérent');
                    }

                    // Si (le nombre de participants max est atteint OU que la date limite d'inscription est dépassée) ET que l'état est 'Ouvert' → l'état passe à 'Cloturée'
                    if (($sortie->getParticipants()->count() >= $sortie->getNbInscriptionMax() || $dateDuJour >= $sortie->getDateLimiteInscription())
                        && $sortie->getEtat()->getLibelle() === 'Ouvert') {

                        $sortie->setEtat($etatCloturee);
                        $this->em->persist($sortie);
                        dump('(Le nombre de participants est trop élevé OU la date d\'inscription est dépassée) ET (l\état est "Ouvert") ');

                        // Sinon si l'état est 'Cloturée' ET le nombre de participants max n'est pas atteint ET que la date limite d'inscription n'est pas dépassée
                        // → l'état passe à 'Ouvert' (Cas d'une activité 'Cloturée' à cause du nombre de participants, mais quelqu'un se désiste avant la date butoir)
                    } elseif ($sortie->getEtat()->getLibelle() === 'Cloturée'
                        && $sortie->getParticipants()->count() < $sortie->getNbInscriptionMax()
                        && $dateDuJour < $sortie->getDateLimiteInscription()) {

                        $sortie->setEtat($etatOuvert);
                        $this->em->persist($sortie);
                        dump('Les conditions permettent de s\'inscrire mais l\'état est "Clouturée"');

                    }
                }
            }
        }

        $this->em->flush();
    }
}