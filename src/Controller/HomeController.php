<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class HomeController extends AbstractController
{
    #[Route('/', name: 'app_home')]
    public function index(): Response
    {
        $form = $this->createForm(\App\Form\ReviewType::class, new \App\Entity\Review(), [
            'action' => $this->generateUrl('app_review_create'),
            'method' => 'POST',
        ]);

        return $this->render('home/index.html.twig', [
            'form' => $form->createView(),
        ]);
    }
}
