<?php

namespace App\Controller;

use App\Entity\UserOrder;
use App\Entity\Visit;
use App\Enum\OrderStatus;
use App\Enum\Reason;
use App\Service\AuthorizationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ApiOrderController extends AbstractController
{
    public function __construct(
        private readonly AuthorizationService $authService,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    #[Route('/api/order/{userOrder}', name: 'get_order', methods: ['GET'])]
    public function getOrder(UserOrder $userOrder): JsonResponse
    {
        $result = $this->authService->authorizeUser();
        if (isset($result['error'])) {
            return $this->json(['error' => $result['error']], 401);
        }
        $user = $result['user'];

        $roles = $user->getRoles();
        $isAuthorized = in_array('ROLE_ADMIN', $roles, true);

        if ($user->getId() !== $userOrder->getUser()->getId() && !$isAuthorized) {
            return $this->json(['error' => 'Access denied'], 403);
        }

        return $this->json(
            data: [
                'data' => [
                    'order' => $userOrder,
                ],
            ],
            context: [
                'groups' => 'get_order',
            ]
        );
    }

    #[Route('/api/order/add', name: 'create_order', methods: 'POST')]
    public function createOrder(): JsonResponse
    {
        $result = $this->authService->authorizeUser();
        if (isset($result['error'])) {
            return $this->json(['error' => $result['error']], 401);
        }

        $user = $result['user'];
        $userOrder = new UserOrder();
        $userOrder->setUser($user);
        $userOrder->setCreationDate(new \DateTime());
        $userOrder->setStatus(OrderStatus::Draft);

        $this->entityManager->persist($userOrder);
        $this->entityManager->flush();

        return $this->json(
            data: [
                'message' => 'Order created successfully',
                'data' => [
                    'order' => $userOrder,
                ],
            ],
            context: [
                'groups' => 'get_order',
            ]
        );
    }

    #[Route('/api/order/{userOrder}/progress', name: 'progress_order', methods: ['PUT'])]
    public function progressOrder(UserOrder $userOrder, Request $request): JsonResponse
    {
        $result = $this->authService->authorizeUser();
        if (isset($result['error'])) {
            return $this->json(['error' => $result['error']], 401);
        }
        $user = $result['user'];

        $roles = $user->getRoles();
        $isAdmin = in_array('ROLE_ADMIN', $roles, true);

        if ($user->getId() !== $userOrder->getUser()->getId() && !$isAdmin) {
            return $this->json(['error' => 'Access denied'], 403);
        }

        switch ($userOrder->getStatus()) {
            case OrderStatus::Draft:
                $visit = new Visit();
                $visit->setUser($userOrder->getUser());
                $visit->setCreationDate(new \DateTime());
                $visit->setReason(Reason::PickUpAnExistingOrder);
                $data = json_decode($request->getContent(), true);
                try {
                    $date = new \DateTime($data['date']);
                } catch (\Exception) {
                    return $this->json(['error' => 'Invalid date format'], 400);
                }

                $visit->setVisitDate($date);
                $this->entityManager->persist($visit);
                $userOrder->setUserVisit($visit);
                $userOrder->setStatus(OrderStatus::InProgress);
                break;

            case OrderStatus::InProgress:
                if (!$isAdmin) {
                    return $this->json(['error' => 'Access denied'], 403);
                }
                $userOrder->setStatus(OrderStatus::ReadyForPickup);
                break;

            case OrderStatus::ReadyForPickup:
                if (!$isAdmin) {
                    return $this->json(['error' => 'Access denied'], 403);
                }
                $userOrder->setStatus(OrderStatus::Complete);
                break;
            default:
                return $this->json(['error' => 'cannot be progressed!']);
        }

        $this->entityManager->flush();

        return $this->json(
            data: [
                'data' => [
                    'order' => $userOrder,
                ],
            ],
            context: [
                'groups' => 'get_order',
            ]
        );
    }
}
