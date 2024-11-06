<?php

namespace App\Repository;

use App\Entity\Sortie;
use App\Form\SortieRechercher;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;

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
//https://symfony.com/doc/current/doctrine.html

        public function rechercherSortieParFiltre(SortieRechercher $value): array
        {
            $queryBuilder = $this->createQueryBuilder('sortie')
                ->leftJoin('sortie.campus','campus')
                ->leftJoin('sortie.organisateur','organisateur')
                ->leftJoin('sortie.participants','participants');


//            if ($value->getCampus()){
//                $queryBuilder
//                    ->andWhere('campus.nom LIKE :value')
//                    ->setParameter('value', $value->getCampus());
//            }

            dump($value);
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
//            if($value->organisateur()){
//                $queryBuilder = $this->createQueryBuilder('sortie')
//                    ->andWhere('sortie.organisateur.id = :value')
//                    ->setParameter('value', $this->getParticipant()->getId());
//            }
//            if ($value->participant){
//                $queryBuilder = $this->createQueryBuilder('sortie')
//                    ->andWhere('sortie.participant = :value')
//                    ->setParameter('value', $value->participant);
//            }
            $queryBuilder->orderBy('sortie.dateHeureDebut', 'DESC');

            $query = $queryBuilder->getQuery();
            return $query->execute();

        }
    public function rechercherSortieParFiltreTest($value): array
    {
        $em=$this->getEntityManager();
        $dql = "SELECT sortie FROM App\Entity\Sortie s";

        if ($value->getNom()) {
            $queryNom = $value->getNom();
        }
        if ($value->getDateDebutRecherche()) {
            $queryDateDebutRecherche = $value->getDateDebutRecherche();
        }
        if ($value->getDateFinRecherche()) {
            $queryDateFinRecherche = $value->getDateFinRecherche();
        }

        $query = $em->createQuery($dql);

        return $query->getResult();

    }

//        public function rechercherSortieParFiltre($sortieRechercher): void
//        {
//
//            if(isEmpty($sortieRechercher->getNom())) {
//
//                $dql = 'select sortie where nom like :nom';
//                $query = $this->getEntityManager()->createQuery($dql);
//                $query->setParameter('nom', '%'.$sortieRechercher->getNom().'%');
//
//            }
//            echo $query->getResult();
//
//
//        }
}
