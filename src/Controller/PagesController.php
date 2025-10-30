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

#[Route('/about', name: 'app_about')]
    public function aboutPage(): Response
    {
        return $this->render('about.html.twig');
    }




    #[Route('/return', name: 'app_return')]
    public function return(): RedirectResponse
    {
        return $this->redirectToRoute('app_frontpage');
    }
}
