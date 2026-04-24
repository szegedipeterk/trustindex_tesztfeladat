<?php

namespace App\Service;

use App\Entity\Review;
use App\Repository\ReviewRepository;
use Doctrine\ORM\EntityManagerInterface;
use Knp\Component\Pager\Pagination\PaginationInterface;
use Knp\Component\Pager\PaginatorInterface;

class ReviewService
{
    private const int PER_PAGE = 10;

    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly ReviewRepository $reviewRepository,
        private readonly PaginatorInterface $paginator,
    ) {
    }

    public function handleNewReview(Review $review): void
    {
        $this->entityManager->persist($review);
        $this->entityManager->flush();
    }

    public function getPaginatedReviews(int $page, ?string $searchTerm): PaginationInterface
    {
        $query = $this->reviewRepository->getSearchQuery($searchTerm);

        return $this->paginator->paginate(
            $query,
            $page,
            self::PER_PAGE
        );
    }

    public function getPaginatedCompanyStats(int $page, ?string $searchTerm): PaginationInterface
    {
        $query = $this->reviewRepository->getCompanyStatsQuery($searchTerm);

        return $this->paginator->paginate(
            $query,
            $page,
            self::PER_PAGE,
            [
                'distinct' => false,
                'wrap-queries' => true,
            ]
        );
    }

    public function getPaginatedCompanyReviews(string $companyName, int $page): PaginationInterface
    {
        $query = $this->reviewRepository->getCompanyReviewsQuery($companyName);

        return $this->paginator->paginate(
            $query,
            $page,
            self::PER_PAGE,
            ['distinct' => false]
        );
    }
}
