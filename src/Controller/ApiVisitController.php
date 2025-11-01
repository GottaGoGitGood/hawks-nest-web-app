<?php

namespace App\Controller;

use App\Entity\Visit;
use App\Enum\VisitStatus;
use App\Service\AuthorizationService;
use Doctrine\ORM\EntityManagerInterface;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\Request;
use Symfony\Component\Routing\Attribute\Route;

final class ApiVisitController extends AbstractController
{
    public function __construct(
        private readonly AuthorizationService $authService,
        private readonly EntityManagerInterface $entityManager,
    ) {
    }

    #[Route('/api/visit/{visit}', name: 'get_visit', methods: ['GET'])]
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

    #[Route('/api/visit/add', name: 'create_visit', methods: ['POST'])]
    public function createVisit(): JsonResponse
    {
        $result = $this->authService->authorizeUser();
        if (isset($result['error'])) {
            return $this->json(['error' => $result['error']], 401);
        }

        $user = $result['user'];
        $visit = new Visit();
        $visit->setUser($user);
        $visit->setDate(new \DateTime());
        $visit->setVisitStatus(VisitStatus::Draft);

        $this->entityManager->persist($visit);
        $this->entityManager->flush();

        return $this->json(
            data: [
                'message' => 'Visit created successfully',
                'data' => [
                    'visit' => $visit,
                ],
            ],
            context: [
                'groups' => 'get_visit',
            ]
        );
    }

    #[Route('/api/visit/{visit}/edit', name: 'update_visit', methods: ['PUT'])]
    public function updateVisit(Visit $visit, Request $request): JsonResponse
    {
        $result = $this->authService->authorizeUser();
        if (isset($result['error'])) {
            return $this->json(['error' => $result['error']], 401);
        }
        $user = $result['user'];

        if ($user->getId() !== $visit->getUser()->getId()) {
            return $this->json(['error' => 'Access denied'], 403);
        }
        $data = json_decode($request->getContent(), true);
        try {
            $status = VisitStatus::from($data['status']);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }

        $visit->setVisitStatus($status);
        $this->entityManager->flush();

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
