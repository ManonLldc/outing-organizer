<?php

namespace App\Repository;

use App\Entity\Sortie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\QueryBuilder;
use Doctrine\Persistence\ManagerRegistry;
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
            if (empty($value->nom)) {
                $queryBuilder = $this->createQueryBuilder('sortie')
                    ->andWhere('sortie.nom LIKE :value')
                    ->setParameter('value', '%'.$value->getNom().'%');
            }
//            if (empty($value->dateDebut)) {
//                $queryBuilder = $this->createQueryBuilder('sortie')
//                    ->andWhere('sortie.dateDebut < :value')
//                    ->setParameter('value', $value->getDateDebutRecherche());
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
