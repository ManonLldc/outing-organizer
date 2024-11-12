<?php

namespace App\Repository;

use App\Entity\Participant;
use App\Entity\Sortie;
use App\Form\SortieRechercher;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use http\Client\Curl\User;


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
    public function rechercherParCampusUtilisateur(Participant $user): array
    {
        $queryBuilder = $this->createQueryBuilder('sortie')
            ->where('sortie.campus = :campus')
            ->setParameter('campus', $user->getCampus());

        $query = $queryBuilder->getQuery();
        return $query->execute();

    }

//https://symfony.com/doc/current/doctrine.html

        public function rechercherSortieParFiltre(SortieRechercher $value, Participant $user): array
        {
            $queryBuilder = $this->createQueryBuilder('sortie')
                ->leftJoin('sortie.campus','campus')
                ->leftJoin('sortie.etat','etat');




            if ($value->getCampus()){
                $queryBuilder
                    ->andWhere('campus.nom LIKE :campus')
                    ->setParameter('campus', $value->getCampus()->getNom());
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
                    ->setParameter('organisateur', $user->getId());
            }
            if($value->getInscrit()){
                $queryBuilder
                    ->andWhere(':inscrit MEMBER OF sortie.participants')
                    ->setParameter('inscrit', $user->getId());
            }
            if($value->getNonInscrit()){
                $queryBuilder
                    ->andWhere(':inscrit NOT MEMBER OF sortie.participants')
                    ->setParameter('inscrit', $user->getId());
            }
            if ($value->getPassees()){
                $queryBuilder
                    ->andWhere('etat.libelle LIKE :etat')
                    ->setParameter('etat', "Passée");

            }


            $queryBuilder->orderBy('sortie.dateHeureDebut', 'DESC');

            $query = $queryBuilder->getQuery();
            return $query->execute();

        }

}
