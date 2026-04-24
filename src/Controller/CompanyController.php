<?php

namespace App\Controller;

use App\Repository\ReviewRepository;
use App\Service\ReviewService;
use Knp\Component\Pager\PaginatorInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

class CompanyController extends AbstractController
{
    #[Route('/companies', name: 'app_company_stats')]
    public function index(Request $request, ReviewService $reviewService): Response {
        $searchTerm = $request->query->get('q');
        $page = $request->query->getInt('page', 1);

        return $this->render('company/index.html.twig', [
            'stats' => $reviewService->getPaginatedCompanyStats($page, $searchTerm),
            'searchTerm' => $searchTerm,
        ]);
    }

    #[Route('/companies/{companyName}/reviews', name: 'app_company_reviews')]
    public function reviews(string $companyName, Request $request, ReviewService $reviewService): Response {
        $page = $request->query->getInt('page', 1);

        return $this->render('company/company_reviews.html.twig', [
            'companyName' => $companyName,
            'reviews' => $reviewService->getPaginatedCompanyReviews($companyName, $page),
        ]);
    }
}
