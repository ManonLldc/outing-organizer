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
        $queryBuilder = $this->sortieRepository->createQueryBuilder('sortie')
            ->innerJoin('sortie.etat', 'etat')
            ->innerJoin('sortie.participants', 'participants')
            ->addSelect('etat', 'participants');

        $query = $queryBuilder->getQuery();
        $sorties = $query->execute();

//        // On récupère toutes les sorties et tous les états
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

        foreach ($sorties as $sortie) {
            $dureeInt = $sortie->getDuree();

            // Si la date de limite d'inscription est supérieure à la date de début, alors la date limite d'inscription est fixée à la date de début
            if ($sortie->getDateLimiteInscription() > $sortie->getDateHeureDebut()) {

                $sortie->setDateLimiteInscription($sortie->getDateHeureDebut());
                $this->em->persist($sortie);
            }

            // Si l'un des attributs qui sert pour les tests n'est pas défini, on fixe l'état à 'En création'
            if (!$sortie->getDateHeureDebut() || !$sortie->getDateLimiteInscription() || !$sortie->getDuree()
                || !$sortie->getParticipants() || !$sortie->getNbInscriptionMax() || !$sortie->getEtat()) {

                $sortie->setEtat($etatEnCreation);
                $this->em->persist($sortie);

            } else {

                // On ne fait des traitements que si l'état n'est pas "Annulée"
                if ($sortie->getEtat()->getLibelle() != 'Annulée') {

                    // Si la date de début est dépassée, trois cas possibles
                    if ($dateDuJour >= $sortie->getDateHeureDebut()) {

                        // Si la date de début est dépassée depuis plus d'un mois → l'état passe à 'Historisée'
                        if ($dateDuJour >= $sortie->getDateHeureDebut()->add(new \DateInterval('P1M'))) {

                            $sortie->setEtat($etatHistorisee);
                            $this->em->persist($sortie);

                        // Sinon, si l'activité est terminée, mais depuis moins d'un mois → l'état passe à 'Passée'
                        } elseif ($dateDuJour >= $sortie->getDateHeureDebut()->add(new \DateInterval('PT' . "$dureeInt" . 'M'))) {

                            $sortie->setEtat($etatPassee);
                            $this->em->persist($sortie);

                        // Sinon → l'activité est en cours
                        } else {

                            $sortie->setEtat($etatEnCours);
                            $this->em->persist($sortie);
                        }

                    // Içi ça signifie que la date de début n'est pas dépassée
                    } else {

                        // Avant de poursuivre, si l'état n'est ni "En création", ni "Ouvert", ni "Cloturé", on est dans un état incohérent → l'état passe à 'En Création'
                        if ($sortie->getEtat()->getLibelle() != 'En création' && $sortie->getEtat()->getLibelle() != 'Ouvert' && $sortie->getEtat()->getLibelle() != 'Cloturée') {

                            $sortie->setEtat($etatEnCreation);
                            $this->em->persist($sortie);
                        }

                        // S'il y a plus d'un participant inscrit, l'état ne peut pas être 'En création' → passage à 'Ouvert'
                        if ($sortie->getParticipants()->count() > 1
                            && $sortie->getEtat()->getLibelle() === 'En création') {

                            $sortie->setEtat($etatOuvert);
                            $this->em->persist($sortie);
                        }

                        // Si (le nombre de participants max est atteint OU que la date limite d'inscription est dépassée) ET que l'état est 'Ouvert' → l'état passe à 'Cloturée'
                        if (($sortie->getParticipants()->count() >= $sortie->getNbInscriptionMax() || $dateDuJour >= $sortie->getDateLimiteInscription())
                            && $sortie->getEtat()->getLibelle() === 'Ouvert') {

                            $sortie->setEtat($etatCloturee);
                            $this->em->persist($sortie);

                        // Sinon si l'état est 'Cloturée' ET le nombre de participants max n'est pas atteint ET que la date limite d'inscription n'est pas dépassée
                        // → l'état passe à 'Ouvert' (Cas d'une activité 'Cloturée' à cause du nombre de participants, mais quelqu'un se désiste avant la date butoir)
                        } elseif ($sortie->getEtat()->getLibelle() === 'Cloturée'
                            && $sortie->getParticipants()->count() < $sortie->getNbInscriptionMax()
                            && $dateDuJour < $sortie->getDateLimiteInscription()) {

                            $sortie->setEtat($etatOuvert);
                            $this->em->persist($sortie);
                        }
                    }
                }
            }
        }

        $this->em->flush();
    }
}