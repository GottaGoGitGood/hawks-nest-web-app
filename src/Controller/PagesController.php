<?php

namespace App\Controller;

use App\Entity\Inventory;
use App\Service\SemesterDataService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;

final class PagesController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly SemesterDataService $smstrSvc,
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
            'categories' => $this->getCategories(),
            'items' => $this->entityManager->getRepository(Inventory::class)->findAll(),
        ]);
    }

    #[Route('/placeorders/{category}', name: 'app_placeOrdersCategory')]
    public function placeOrdersCategoryPage(string $category): Response
    {
        return $this->render('placeorders.html.twig', [
            'categories' => $this->getCategories(),
            'items' => $this->entityManager->getRepository(Inventory::class)->findBy(['category' => $category]),
            'currentCategory' => $this->getCategories()[$category] ?? ucfirst($category),
        ]);
    }

    private function getCategories(): array
    {
        return [
            'beans' => 'Beans',
            'breakfast' => 'Breakfast',
            'canned_vegetables' => 'Canned Vegetables',
            'fruit' => 'Fruit',
            'meal_prep' => 'Meal prep',
            'meat' => 'Meat',
            'miscellaneous' => 'Miscellaneous',
            'personal_care' => 'Personal Care',
            'ramen_mac_and_cheese' => 'Ramen/Mac and Cheese',
            'snack' => 'Snack',
            'soup_canned' => 'Soup/Canned',
            'startch_and_sauce' => 'Starch and Sauce',
        ];
    }

    #[Route('/terms', name: 'terms_test')]
    public function termsTest(): Response
    {
        $termArray = $this->smstrSvc->getAllTerms();

        return $this->render('terms.html.twig', ['terms' => $termArray]);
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

    #[Route('/previousorders', name: 'app_previousorders')]
    public function previousOrders(): Response
    {
        return $this->render('previousorders.html.twig');
    }
}
