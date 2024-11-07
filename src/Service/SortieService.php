<?php

namespace App\Service;

use App\Repository\EtatRepository;
use App\Repository\SortieRepository;
use Doctrine\ORM\EntityManagerInterface;


class SortieService
{
    private SortieRepository $sortieRepository;
    private EtatRepository $etatRepository;
    private EntityManagerInterface $entityManager;

    public function __construct(SortieRepository $sortieRepository, EtatRepository $etatRepository,EntityManagerInterface $entityManager)
    {
        $this->sortieRepository = $sortieRepository;
        $this->etatRepository = $etatRepository;
        $this->entityManager = $entityManager;
    }

    /*
     * Callbacks pour filtrer les entrées du tableau d'états
     */
    private function cloturee ($etat): Array {
        return $etat['libelle'] === 'Cloturée';
    }

    private function ouvert ($etat): Array {
        return $etat['libelle'] === 'Ouvert';
    }

    private function enCours ($etat): Array {
        return $etat['libelle'] === 'Activité en cours';
    }

    private function passee ($etat): Array {
        return $etat['libelle'] === 'Passée';
    }

    private function historisee ($etat): Array {
        return $etat['libelle'] === 'Historisée';
    }

    /**
     * @return void
     */
    public function mettreAJourEtatSorties(): void
    {
        // On récupère toutes les sorties
        // TODO : Factoriser avec la route "app_sorties" ?
        $sorties = $this->sortieRepository->findAll();
        $etats = $this->etatRepository->findAll();

        $etatCloturee = array_filter($etats, "cloturee");
        $etatOuvert = array_filter($etats, "ouvert");
        $etatEnCours = array_filter($etats, "enCours");
        $etatPassee = array_filter($etats, "passee");
        $etatHistorisée = array_filter($etats, "historisee");

        dump($etatOuvert);
        dd($etats);

        $dateDuJour = new \DateTimeImmutable();

        foreach ($sorties as $sortie) {

            // Si le nombre de participants max est atteint ou que la date limite d'inscription est dépassée
            if (count($sortie->getParticipants()) >= $sortie->getNbInscriptionMax() || $dateDuJour > $sortie->getDateLimiteInscription()) {
                $sortie->setEtat($etats[]);
            }
        }
    }

}