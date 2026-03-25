<?php

namespace App\Repository;

use App\Entity\Serie;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Tools\Pagination\Paginator;
use Doctrine\Persistence\ManagerRegistry;
use PHPUnit\Framework\Attributes\DependsExternalUsingShallowClone;

/**
 * @extends ServiceEntityRepository<Serie>
 */
class SerieRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Serie::class);
    }

public function findBestSerie(int $page = 1)
{
    //DQL
//    $dql = "SELECT s FROM App\Entity\Serie AS s
//    WHERE s.vote > 8
//    AND s.popularity > 1000
//    ORDER BY s.popularity DESC";
//
//    $query = $this ->getEntityManager()->createQuery($dql);





//    //DQL
//    $dql =
//        "SELECT s, seasons.number FROM App\Entity\Serie AS s
//    LEFT JOIN s.seasons AS seasons
//    ORDER BY s.popularity DESC
//    ";
//$query = $this ->getEntityManager()->createQuery($dql);



    $qb = $this->createQueryBuilder('s');
//        ->andWhere('s.vote > 8')
//        ->andWhere('s.popularity > 1000')

    $qb  ->addOrderBy('s.popularity', 'DESC');
    //joiture+select
    $qb ->leftJoin('s.seasons', 'seasons');
    $qb ->addSelect('seasons');

    $query = $qb->getQuery();
    $query->setMaxResults(50);
    $offset = ($page - 1) * 50;
    $query->setFirstResult($offset);
    //permet dde gerer la pagination sur jointure

    $paginator = new Paginator($query);
    return $paginator;

}
}
