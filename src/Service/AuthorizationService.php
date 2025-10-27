<?php

namespace App\Service;

use App\Entity\User;
use Doctrine\Persistence\ManagerRegistry;
use Firebase\JWT\JWT;
use Firebase\JWT\Key;
use Symfony\Component\HttpFoundation\RequestStack;

class AuthorizationService
{
    public function __construct(
        private readonly ManagerRegistry $doctrine,
        private readonly RequestStack $requestStack,
    ) {
    }

    public function authorizeUser(): array
    {
        $headers = $this->requestStack->getCurrentRequest()->headers;
        $authorization = $headers->get('Authorization');
        $authorization = preg_replace('/^Bearer /', '', (string) $authorization);

        if (!$authorization) {
            return ['error' => 'Missing authorization header'];
        }

        $key = $_ENV['JWT_SECRET'];
        try {
            $token = JWT::decode($authorization, new Key($key, 'HS256'));
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }

        $user = $this->doctrine->getRepository(User::class)->find($token->sub);

        return ['user' => $user];
    }
}
