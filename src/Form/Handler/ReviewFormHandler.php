<?php

namespace App\Form\Handler;

use App\Entity\Review;
use App\Form\ReviewType;
use App\Service\ReviewService;
use Symfony\Component\Form\FormFactoryInterface;
use Symfony\Component\Form\FormInterface;
use Symfony\Component\HttpFoundation\Request;

class ReviewFormHandler
{
    public function __construct(
        private readonly FormFactoryInterface $formFactory,
        private readonly ReviewService $reviewService
    ) {}

    public function handle(Request $request): FormResult
    {
        $review = new Review();
        $form = $this->formFactory->create(ReviewType::class, $review);
        $form->handleRequest($request);

        if ($form->isSubmitted() && $form->isValid()) {
            $this->reviewService->handleNewReview($review);

            return new FormResult(true);
        }

        return new FormResult(false, $form);
    }
}
