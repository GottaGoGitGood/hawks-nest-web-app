<?php

namespace App\Service;

use Symfony\Contracts\HttpClient\HttpClientInterface;

// @todo implement proper caching.
final readonly class SemesterDataService
{
    private string $apiRoot;

    public function __construct(
        private HttpClientInterface $client,
    ) {
        // @todo handle errors if HFC_API_ROOT not set in environment.
        $this->apiRoot = $_ENV['HFC_API_ROOT'];
    }

    public function getCurrentTerm(): array
    {
        try {
            $response = $this->client->request(
                'GET',
                "{$this->apiRoot}/current-term",
            );
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }

        $content = $response->toArray();

        return $content[array_key_first($content)];
    }

    public function getAllTerms(): array
    {
        try {
            $response = $this->client->request(
                'GET',
                "{$this->apiRoot}/terms",
            );
        } catch (\Exception $e) {
            return ['error' => $e->getMessage()];
        }

        return $response->toArray();
    }
}
