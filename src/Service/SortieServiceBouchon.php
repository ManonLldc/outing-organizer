<?php

namespace App\Service;

use App\Entity\Etat;
use App\Repository\EtatRepository;
use Doctrine\ORM\EntityManagerInterface;


class SortieServiceBouchon
{
    /**
     * @return void
     */
    public function testMettreAJourEtatSortie($sortie): void
    {
        $etatEnCreation = new Etat();
        $etatEnCreation->setLibelle('En création');
        $etatEnCours = new Etat();
        $etatEnCours->setLibelle('Activité en cours');
        $etatPassee = new Etat();
        $etatPassee->setLibelle('Passée');
        $etatOuvert = new Etat();
        $etatOuvert->setLibelle('Ouvert');
        $etatCloturee = new Etat();
        $etatCloturee->setLibelle('Cloturée');
        $etatHistorisee = new Etat();
        $etatHistorisee->setLibelle('Historisée');

        $dateDuJour = new \DateTime('now');

        $dureeInt = $sortie->getDuree();

        // Si la date de limite d'inscription est supérieure à la date de début, alors la date limite d'inscription est fixée à la date de début
        if ($sortie->getDateLimiteInscription() > $sortie->getDateHeureDebut()) {

            $sortie->setDateLimiteInscription($sortie->getDateHeureDebut());
        }

        // Si l'un des attributs qui sert pour les tests n'est pas défini, on fixe l'état à 'En création'
        if (!$sortie->getDateHeureDebut() || !$sortie->getDateLimiteInscription() || !$sortie->getDuree()
            || !$sortie->getParticipants() || !$sortie->getNbInscriptionMax() || !$sortie->getEtat()) {

            $sortie->setEtat($etatEnCreation);

        } else {

            // On ne fait des traitements que si l'état n'est pas "Annulée"
            if ($sortie->getEtat()->getLibelle() != 'Annulée') {

                // Si la date de début est dépassée, trois cas possibles
                if ($dateDuJour >= $sortie->getDateHeureDebut()) {

                    // Si la date de début est dépassée depuis plus d'un mois → l'état passe à 'Historisée'
                    if ($dateDuJour >= $sortie->getDateHeureDebut()->add(new \DateInterval('P1M'))) {

                        $sortie->setEtat($etatHistorisee);

                        // Sinon, si l'activité est terminée, mais depuis moins d'un mois → l'état passe à 'Passée'
                    } elseif ($dateDuJour >= $sortie->getDateHeureDebut()->add(new \DateInterval('PT' . "$dureeInt" . 'M'))) {

                        $sortie->setEtat($etatPassee);

                        // Sinon → l'activité est en cours
                    } else {

                        $sortie->setEtat($etatEnCours);
                    }

                    // Içi ça signifie que la date de début n'est pas dépassée
                } else {

                    // Avant de poursuivre, si l'état n'est ni "En création", ni "Ouvert", ni "Cloturé", on est dans un état incohérent → l'état passe à 'En Création'
                    if ($sortie->getEtat()->getLibelle() != 'En création' && $sortie->getEtat()->getLibelle() != 'Ouvert' && $sortie->getEtat()->getLibelle() != 'Cloturée') {

                        $sortie->setEtat($etatEnCreation);
                    }

                    // S'il y a plus d'un participant inscrit, l'état ne peut pas être 'En création' → passage à 'Ouvert'
                    if ($sortie->getParticipants()->count() > 1
                        && $sortie->getEtat()->getLibelle() === 'En création') {

                        $sortie->setEtat($etatOuvert);
                    }

                    // Si (le nombre de participants max est atteint OU que la date limite d'inscription est dépassée) ET que l'état est 'Ouvert' → l'état passe à 'Cloturée'
                    if (($sortie->getParticipants()->count() >= $sortie->getNbInscriptionMax() || $dateDuJour >= $sortie->getDateLimiteInscription())
                        && $sortie->getEtat()->getLibelle() === 'Ouvert') {

                        $sortie->setEtat($etatCloturee);

                        // Sinon si l'état est 'Cloturée' ET le nombre de participants max n'est pas atteint ET que la date limite d'inscription n'est pas dépassée
                        // → l'état passe à 'Ouvert' (Cas d'une activité 'Cloturée' à cause du nombre de participants, mais quelqu'un se désiste avant la date butoir)
                    } elseif ($sortie->getEtat()->getLibelle() === 'Cloturée'
                        && $sortie->getParticipants()->count() < $sortie->getNbInscriptionMax()
                        && $dateDuJour < $sortie->getDateLimiteInscription()) {

                        $sortie->setEtat($etatOuvert);
                    }
                }
            }
        }
    }
}