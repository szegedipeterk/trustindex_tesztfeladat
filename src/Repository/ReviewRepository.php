<?php

namespace App\Repository;

use App\Entity\Review;
use Doctrine\Bundle\DoctrineBundle\Repository\ServiceEntityRepository;
use Doctrine\ORM\Query;
use Doctrine\Persistence\ManagerRegistry;

/**
 * @extends ServiceEntityRepository<Review>
 */
class ReviewRepository extends ServiceEntityRepository
{
    public function __construct(ManagerRegistry $registry)
    {
        parent::__construct($registry, Review::class);
    }

    public function getSearchQuery(?string $searchTerm): Query
    {
        $qb = $this->createQueryBuilder('r')
            ->orderBy('r.createdAt', 'DESC');

        if ($searchTerm) {
            $qb->andWhere('r.companyName LIKE :term')
                ->setParameter('term', '%' . $searchTerm . '%');
        }

        return $qb->getQuery();
    }

    public function getCompanyStatsQuery(?string $searchTerm): Query
    {
        $qb = $this->createQueryBuilder('r')
            ->select('r.companyName', 'COUNT(r.id) as reviewCount', 'AVG(r.rating) as avgRating')
            ->groupBy('r.companyName')
            ->orderBy('avgRating', 'DESC');

        if ($searchTerm) {
            $qb->andWhere('r.companyName LIKE :term')
                ->setParameter('term', '%' . $searchTerm . '%');
        }

        return $qb->getQuery();
    }

    public function getCompanyReviewsQuery(string $companyName): Query
    {
        $qb = $this->createQueryBuilder('r')
            ->where('r.companyName = :name')
            ->setParameter('name', $companyName)
            ->orderBy('r.createdAt', 'DESC');

        return $qb->getQuery();
    }
}
