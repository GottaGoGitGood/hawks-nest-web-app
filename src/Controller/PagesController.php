<?php

namespace App\Controller;

use App\Entity\Inventory;
use App\Entity\OrderLineItem;
use App\Entity\UserOrder;
use App\Enum\OrderStatus;
use App\Service\SemesterDataService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\RedirectResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\HttpFoundation\Response;
use Symfony\Component\Routing\Attribute\Route;
use Symfony\Component\Security\Http\Attribute\IsGranted;

final class PagesController extends AbstractController
{
    public function __construct(
        private readonly EntityManagerInterface $entityManager,
        private readonly SemesterDataService $smstrSvc,
        private readonly RequestStack $requestStack,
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
            'cart' => $this->getCart(),
        ]);
    }

    #[IsGranted('ROLE_USER')]
    #[Route('/placeorders/{category}', name: 'app_placeOrdersCategory')]
    public function placeOrdersCategoryPage(string $category): Response
    {
        return $this->render('placeorders.html.twig', [
            'categories' => $this->getCategories(),
            'items' => $this->entityManager->getRepository(Inventory::class)->findBy(['category' => $category]),
            'currentCategory' => $this->getCategories()[$category] ?? ucfirst($category),
        ]);
    }

    #[Route('/orders/add/{id}', name: 'app_addOrder')]
    public function addOrderItem(int $id): RedirectResponse
    {
        $cart = $this->getCart();
        $item = $this->entityManager->getRepository(Inventory::class)->find($id);
        if (!$item instanceof Inventory) {
            $this->addFlash('error', "Item $id is nonexistant.");

            return $this->redirectToRoute('app_placeOrders');
        }
        $cart[$id] = isset($cart[$id]) ? ++$cart[$id] : 1;
        $this->saveCart($cart);
        $this->addFlash('notice', "Order item {$item->getName()}");

        return $this->redirectToRoute('app_placeOrders');
    }

    #[Route('/orderfinish', name: 'app_finishOrder')]
    public function finishOrder(): Response
    {
        $items = [];
        foreach ($this->getCart() as $id => $quantity) {
            $items[] =
            [
                'item' => $this->entityManager->getRepository(Inventory::class)->find($id),
                'quantity' => $quantity,
            ];
        }

        return $this->render('orderfinish.html.twig', ['items' => $items]);
    }

    #[Route('/ordersave', name: 'app_orderSave')]
    public function saveOrder(): RedirectResponse
    {
        $userOrder = new UserOrder();
        $userOrder->setUser($this->getUser());
        $userOrder->setCreationDate(new \DateTime());
        $userOrder->setStatus(OrderStatus::Draft);
        foreach ($this->getCart() as $id => $quantity) {
            $item = $this->entityManager->getRepository(Inventory::class)->find($id);
            $lineItem = new OrderLineItem();
            $lineItem->setInventory($item);
            $lineItem->setQuantity($quantity);
            $userOrder->addOrderLineItem($lineItem);
            $item->setOnHand($item->getOnHand() - $quantity);
            $this->entityManager->persist($item);
        }
        $this->entityManager->persist($userOrder);
        $this->entityManager->flush();
        $this->addFlash('notice', 'Order placed!');
        $this->clearCart();

        return $this->redirectToRoute('app_frontpage');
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

    private function clearCart(): array
    {
        $cart = [];
        $this->requestStack->getSession()->set('cart', $cart);

        return $cart;
    }

    private function saveCart(array $cart): void
    {
        $this->requestStack->getSession()->set('cart', $cart);
    }

    private function getCart(): array
    {
        return $this->requestStack->getSession()->get('cart') ?? $this->clearCart();
    }

    #[Route('/previousorders', name: 'app_previousorders')]
    public function previousOrders(): Response
    {
        return $this->render('previousorders.html.twig');
    }
}
