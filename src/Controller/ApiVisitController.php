<?php

namespace App\Controller;

use App\Entity\User;
use App\Entity\Visit;
use Doctrine\Persistence\ManagerRegistry;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Symfony\Bundle\FrameworkBundle\Controller\AbstractController;
use Symfony\Component\HttpFoundation\JsonResponse;
use Symfony\Component\HttpFoundation\RequestStack;
use Symfony\Component\Routing\Attribute\Route;

final class ApiVisitController extends AbstractController
{
    public function __construct(
        private readonly RequestStack $requestStack,
        private readonly ManagerRegistry $doctrine,
    ) {
    }

    #[Route('/api/visit/{visit}', name: 'api_visit', methods: ['GET'])]
    public function apiVisit(Visit $visit): JsonResponse
    {
        $headers = $this->requestStack->getCurrentRequest()->headers;
        $authorization = $headers->get('Authorization');
        $authorization = preg_replace('/^Bearer /', '', (string) $authorization);

        $key = $_ENV['JWT_SECRET'];
        try {
            $token = JWT::decode($authorization, new Key($key, 'HS256'));
        } catch (\Exception $e) {
            return $this->json(['error' => $e->getMessage()], 401);
        }

        $user = $this->doctrine->getRepository(User::class)->find($token->sub);

        if ($user->getId() !== $visit->getUser()->getId()) {
            return $this->json(['error' => 'access denied'], 403);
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
