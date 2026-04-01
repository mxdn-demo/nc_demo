<?php

namespace App\Repository;

use App\Entity\CabinetNewsItem;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<CabinetNewsItem>
 *
 * @method CabinetNewsItem|null find($id, $lockMode = null, $lockVersion = null)
 * @method CabinetNewsItem|null findOneBy(array $criteria, array $orderBy = null)
 * @method CabinetNewsItem[]    findAll()
 * @method CabinetNewsItem[]    findBy(array $criteria, array $orderBy = null, $limit = null, $offset = null)
 */
class CabinetNewsItemRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, CabinetNewsItem::class);
    }

    //    /**
    //     * @return CabinetNewsItem[] Returns an array of CabinetNewsItem objects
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

    //    public function findOneBySomeField($value): ?CabinetNewsItem
    //    {
    //        return $this->createQueryBuilder('c')
    //            ->andWhere('c.exampleField = :val')
    //            ->setParameter('val', $value)
    //            ->getQuery()
    //            ->getOneOrNullResult()
    //        ;
    //    }
}
