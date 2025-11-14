<?php

namespace App\Controller;

use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PagesController extends AbstractController
{
    #[Route('/', name: 'app_frontpage')]
    public function index(): Response
    {
        return $this->render('frontpage.html.twig');
    }

    #[Route('/placeorders', name: 'app_placeOrders')]
    public function placeOrdersPage(): Response
    {
        return $this->render('placeorders.html.twig');
    }

    #[Route('/return', name: 'app_return')]
    public function return(): RedirectResponse
    {
        return $this->redirectToRoute('app_frontpage');
    }

    #[Route('/schedulevisit', name: 'schedulevisit')]
    public function scheduleVisit(): Response
    {
        return $this->render('schedule_visit.html.twig');
    }
    
    #[Route('/learn', name: 'app_learn')]
    public function learn(): Response
    {
        return $this->render('learn.html.twig');
    }
}
