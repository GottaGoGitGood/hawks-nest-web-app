<?php

namespace App\Controller;

use App\Entity\Visit;
use App\Service\AuthorizationService;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\Routing\Attribute\Route;

final class ApiVisitController extends AbstractController
{
    public function __construct(
        private readonly AuthorizationService $authService,
    ) {
    }

    #[Route('/api/visit/{visit}', name: 'api_visit', methods: ['GET'])]
    public function getVisit(Visit $visit): JsonResponse
    {
        $result = $this->authService->authorizeUser();
        if (isset($result['error'])) {
            return $this->json(['error' => $result['error']], 401);
        }
        $user = $result['user'];

        if ($user->getId() !== $visit->getUser()->getId()) {
            return $this->json(['error' => 'Access denied'], 403);
        }

        return $this->json(
            data: [
                'data' => [
                    'visit' => $visit,
                ],
            ],
            context: [
                'groups' => 'get_visit',
            ]
        );
    }
}
