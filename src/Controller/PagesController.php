<?php

namespace App\Controller;

use App\Entity\Inventory;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PagesController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    #[Route('/', name: 'app_frontpage')]
    public function index(): Response
    {
        return $this->render('frontpage.html.twig');
    }

    #[Route('/placeorders', name: 'app_placeOrders')]
    public function placeOrdersPage(): Response
    {
        return $this->render('placeorders.html.twig', [
            'items' => $this->entityManager->getRepository(Inventory::class)->findAll(),
        ]);
    }

    #[Route('/return', name: 'app_return')]
    public function return(): RedirectResponse
    {
        return $this->redirectToRoute('app_frontpage');
    }
}
