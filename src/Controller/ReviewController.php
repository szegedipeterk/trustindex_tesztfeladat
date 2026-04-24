<?php

namespace App\Controller;

use App\Entity\Review;
use App\Form\Handler\ReviewFormHandler;
use App\Form\ReviewType;
use App\Service\ReviewService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

class ReviewController extends AbstractController
{
    #[Route('/reviews', name: 'app_review_index', methods: ['GET'])]
    public function index(Request $request, ReviewService $reviewService): Response
    {
        return $this->render('review/index.html.twig', [
            'reviews' => $reviewService->getPaginatedReviews(
                $request->query->getInt('page', 1),
                $request->query->get('q')
            ),
            'searchTerm' => $request->query->get('q'),
        ]);
    }

    #[Route('/reviews/create', name: 'app_review_create', methods: ['POST'])]
    public function create(Request $request, ReviewFormHandler $formHandler): Response
    {
        $result = $formHandler->handle($request);

        if ($result->success) {
            return $this->json([
                'success' => true,
                'message' => 'Köszönjük a véleményed!',
            ]);
        }

        return $this->json([
            'success' => false,
            'message' => 'Hiba történt',
        ], 400);
    }

    #[Route('/reviews/{id}', name: 'app_review_show', methods: ['GET'])]
    public function show(Review $review): Response
    {
        return $this->render('review/review_item.html.twig', [
            'review' => $review,
        ]);
    }
}
