<?php

namespace App\Repository;

use App\Entity\Sortie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
use http\Client\Curl\User;
use function PHPUnit\Framework\isEmpty;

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

        public function rechercherSortieParFiltre($value): array
        {
            $queryBuilder = $this->createQueryBuilder('sortie');
            if ($value->getNom()) {
                $queryBuilder = $this->createQueryBuilder('sortie')
                    ->andWhere('sortie.nom LIKE :value')
                    ->setParameter('value', '%'.$value->getNom().'%');
            }
            if ($value->getDateHeureDebut()) {
                $queryBuilder = $this->createQueryBuilder('sortie')
                    ->andWhere('sortie.dateHeureDebut >= :value')
                    ->setParameter('value', $value->getDateDebutRecherche());
            }
//            if (!empty($value->dateHeureFin)) {
//                $queryBuilder
//                    ->andWhere('sortie.dateHeureDebut <= :value')
//                    ->setParameter('value', $value->getDateFinRecherche());
//            }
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
