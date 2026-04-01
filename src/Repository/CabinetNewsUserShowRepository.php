<?php

namespace App\Repository;

use App\Entity\CabinetNewsUserShow;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CabinetNewsUserShow>
 *
 * @method CabinetNewsUserShow|null find($id, $lockMode = null, $lockVersion = null)
 * @method CabinetNewsUserShow|null findOneBy(array $criteria, array $orderBy = null)
 * @method CabinetNewsUserShow[]    findAll()
 * @method CabinetNewsUserShow[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CabinetNewsUserShowRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CabinetNewsUserShow::class);
    }

    //    /**
    //     * @return CabinetNewsUserShow[] Returns an array of CabinetNewsUserShow objects
    //     */
    //    public function findByExampleField($value): array
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->orderBy('c.id', 'ASC')
    //            ->setMaxResults(10)
    //            ->getQuery()
    //            ->getResult()
    //        ;
    //    }

    //    public function findOneBySomeField($value): ?CabinetNewsUserShow
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
