<?php

namespace App\Repository;

use App\Entity\Participant;
use App\Entity\Sortie;
use App\Form\SortieRechercher;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;


/**
 * @extends ServiceEntityRepository<Sortie>
 */

class SortieRepository extends ServiceEntityRepository
{

    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Sortie::class);
    }

    //    /**
    //     * @return Sortie[] Returns an array of Sortie objects
    public function rechercherParUtilisateur(Participant $user): array
    {
        $queryBuilder = $this->createQueryBuilder('sortie')
            ->innerJoin('sortie.campus','campus')
            ->leftJoin('sortie.etat','etat')
            ->leftJoin('sortie.participants','participants')
            ->leftJoin('sortie.organisateur','organisateur')
            ->where('participants = :user')
            ->setParameter('user', $user)
            ->orderBy('sortie.dateHeureDebut', 'DESC')
            ->addSelect('campus','etat','participants','organisateur');

        $query = $queryBuilder->getQuery();
        return $query->execute();

    }
    /**
     * Recherche des sorties en fonction des filtres spécifiés.
     *
     * Cette méthode construit une requête avec plusieurs critères de filtrage et retourne une liste de sorties
     * correspondant aux paramètres fournis dans l'objet `SortieRechercher` et à l'utilisateur spécifié.
     *
     * @param SortieRechercher $value L'objet contenant les critères de recherche pour les sorties.
     * @param Participant $user L'utilisateur actuellement connecté, utilisé pour filtrer les sorties en fonction de son inscription ou non.
     *
     * @return array Un tableau d'objets `Sortie` correspondant aux critères de recherche.
     *
     * @throws \Doctrine\ORM\Query\QueryException En cas d'erreur lors de l'exécution de la requête.
     */
        public function rechercherSortieParFiltre(SortieRechercher $value, Participant $user): array
        {
            $queryBuilder = $this->createQueryBuilder('sortie')
                ->innerJoin('sortie.campus','campus')
                ->leftJoin('sortie.etat','etat')
                ->leftJoin('sortie.participants','participants')
                ->leftJoin('sortie.organisateur','organisateur')
                ->addSelect('campus','etat','participants','organisateur')
                ->andWhere('etat.libelle != :historisee')
                ->setParameter('historisee', "Historisée");

            if ($value->getPassees()){
                $queryBuilder
                    ->andWhere('etat.libelle LIKE :etat')
                    ->setParameter('etat', "Passée");
            }
            if ($value->getCampus()){
                $queryBuilder
                    ->andWhere('campus = :campus')
                    ->setParameter('campus', $value->getCampus());
            }
            if ($value->getNom()) {
                $queryBuilder
                    ->andWhere('sortie.nom LIKE :nom')
                    ->setParameter('nom', '%' . $value->getNom() . '%');
            }
            if ($value->getDateDebutRecherche()) {
                $queryBuilder
                    ->andWhere('sortie.dateHeureDebut >= :dateDebut')
                    ->setParameter('dateDebut', $value->getDateDebutRecherche());
            }
            if ($value->getDateFinRecherche()) {
                $queryBuilder
                    ->andWhere('sortie.dateHeureDebut <= :dateFin')
                    ->setParameter('dateFin', $value->getDateFinRecherche());
            }
            if($value->getOrganisateur()){
                 $queryBuilder
                    ->andWhere('sortie.organisateur = :organisateur')
                    ->setParameter('organisateur', $user);
            }
            if($value->getInscrit()){
                $queryBuilder
                    ->andWhere(':inscrit MEMBER OF sortie.participants')
                    ->setParameter('inscrit', $user);
            }
            if($value->getNonInscrit()){
                $queryBuilder
                    ->andWhere(':inscrit NOT MEMBER OF sortie.participants')
                    ->setParameter('inscrit', $user);
            }
            $queryBuilder->orderBy('sortie.dateHeureDebut', 'DESC');
            $query = $queryBuilder->getQuery();
            return $query->execute();
        }

}
