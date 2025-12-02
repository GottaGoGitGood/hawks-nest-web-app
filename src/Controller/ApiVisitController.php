<?php

namespace App\Controller;

use App\Entity\Visit;
use App\Enum\Reason;
use App\Repository\VisitRepository;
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
        private readonly VisitRepository $visitRepo,
    ) {
    }

    #[Route('/api/visit/{visit}', name: 'get_visit', methods: ['GET'], requirements: ['visit' => '\d+'])]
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
    public function createVisit(Request $request): JsonResponse
    {
        $result = $this->authService->authorizeUser();
        if (isset($result['error'])) {
            return $this->json(['error' => $result['error']], 401);
        }

        $user = $result['user'];
        $visit = new Visit();
        $visit->setUser($user);
        $data = json_decode($request->getContent(), true);
        try {
            $date = new \DateTime($data['date']);
        } catch (\Exception) {
            return $this->json(['error' => 'Invalid date format'], 400);
        }

        $data = json_decode($request->getContent(), true);

        $note = $data['note'];

        $visit->setVisitDate($date);
        $visit->setCreationDate(new \DateTime());
        $visit->setReason(Reason::PickUpAnExistingOrder);
        $visit->setOpen(true);
        $visit->setNote($note);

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
            $reason = Reason::from($data['reason']);
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 400);
        }
        try {
            $date = new \DateTime($data['date']);
        } catch (\Exception) {
            return $this->json(['error' => 'Invalid date format'], 400);
        }

        $openValidation = strtolower($data['open'] ?? '');
        if (!in_array($openValidation, ['true', 'false'], true)) {
            return $this->json(['error' => 'open must be true or false'], 400);
        }
        $open = 'true' === $openValidation;

        $visit->setVisitDate($date);
        $visit->setReason($reason);
        $visit->setOpen($open);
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

    #[Route('/api/visit/all-visits', name: 'all_visits', methods: ['GET'])]
    public function openVisits(): JsonResponse
    {
        $result = $this->authService->authorizeUser();
        if (isset($result['error'])) {
            return $this->json(['error' => $result['error']], 401);
        }

        $user = $result['user'];

        $roles = $user->getRoles();
        $isAuthorized = in_array('ROLE_ADMIN', $roles, true);

        if (!$isAuthorized) {
            return $this->json(['error' => 'Access denied'], 403);
        }

        $visits = $this->visitRepo->findOpenVisits();

        return $this->json(
            data: ['visits' => $visits],
            context: ['groups' => 'get_visit']
        );
    }
}
