<?php

namespace App\Repository;

use App\Entity\Sortie;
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

        public function rechercherSortieParFiltre($value): array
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
            if ($value->getNom()) {
                $queryBuilder
                    ->andWhere('sortie.nom LIKE :value')
                    ->setParameter('value', '%' . $value->getNom() . '%');
            }
            if ($value->getDateDebutRecherche()) {
                $queryBuilder
                    ->andWhere('sortie.dateHeureDebut >= :value')
                    ->setParameter('value', $value->getDateDebutRecherche());

            }
            if ($value->getDateFinRecherche()) {
                $queryBuilder
                    ->andWhere('sortie.dateHeureDebut <= :value')
                    ->setParameter('value', $value->getDateFinRecherche());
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

            $query = $queryBuilder->getQuery();
            return $query->execute();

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
