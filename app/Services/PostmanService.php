<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class PostmanService
{
    private string $apiKey;
    private string $baseUrl = 'https://api.getpostman.com';

    public function __construct()
    {
        $this->apiKey = config('services.postman.api_key') ?? '';
    }

    /**
     * Get all workspaces
     */
    public function getWorkspaces(): array
    {
        try {
            $response = Http::withHeaders([
                'X-Api-Key' => $this->apiKey,
            ])->get("{$this->baseUrl}/workspaces");

            if ($response->successful()) {
                return $response->json()['workspaces'] ?? [];
            }

            return [];
        } catch (Exception $e) {
            Log::error('Postman API error', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Find workspace by name
     */
    public function findWorkspaceByName(string $workspaceName): ?array
    {
        $workspaces = $this->getWorkspaces();
        return collect($workspaces)->firstWhere('name', $workspaceName);
    }

    /**
     * Create or update a Postman collection
     */
    public function createCollection(array $collectionData, ?string $workspaceId = null): ?array
    {
        try {
            $url = "{$this->baseUrl}/collections";
            $data = ['collection' => $collectionData];
            
            if ($workspaceId) {
                $url .= "?workspace={$workspaceId}";
            }

            $response = Http::withHeaders([
                'X-Api-Key' => $this->apiKey,
            ])->post($url, $data);

            if ($response->successful()) {
                Log::info('Postman collection created', ['collection_id' => $response->json()['collection']['id'] ?? null]);
                return $response->json();
            }

            Log::error('Failed to create Postman collection', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return null;
        } catch (Exception $e) {
            Log::error('Postman API error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Update an existing Postman collection
     */
    public function updateCollection(string $collectionId, array $collectionData, ?string $workspaceId = null): ?array
    {
        try {
            $url = "{$this->baseUrl}/collections/{$collectionId}";
            $data = ['collection' => $collectionData];
            
            if ($workspaceId) {
                $url .= "?workspace={$workspaceId}";
            }

            $response = Http::withHeaders([
                'X-Api-Key' => $this->apiKey,
            ])->put($url, $data);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Failed to update Postman collection', [
                'collection_id' => $collectionId,
                'status' => $response->status()
            ]);

            return null;
        } catch (Exception $e) {
            Log::error('Postman API error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Delete a collection
     */
    public function deleteCollection(string $collectionId): bool
    {
        try {
            $response = Http::withHeaders([
                'X-Api-Key' => $this->apiKey,
            ])->delete("{$this->baseUrl}/collections/{$collectionId}");

            return $response->successful();
        } catch (Exception $e) {
            Log::error('Postman API error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get all collections
     */
    public function getCollections(): array
    {
        try {
            $response = Http::withHeaders([
                'X-Api-Key' => $this->apiKey,
            ])->get("{$this->baseUrl}/collections");

            if ($response->successful()) {
                return $response->json()['collections'] ?? [];
            }

            return [];
        } catch (Exception $e) {
            Log::error('Postman API error', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get a specific collection
     */
    public function getCollection(string $collectionId): ?array
    {
        try {
            $response = Http::withHeaders([
                'X-Api-Key' => $this->apiKey,
            ])->get("{$this->baseUrl}/collections/{$collectionId}");

            if ($response->successful()) {
                return $response->json()['collection'] ?? null;
            }

            return null;
        } catch (Exception $e) {
            Log::error('Postman API error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Create a collection from Laravel routes
     */
    public function generateCollectionFromRoutes(string $collectionName, string $baseUrl = '{{base_url}}'): array
    {
        $routes = \Illuminate\Support\Facades\Route::getRoutes();
        $items = [];

        foreach ($routes as $route) {
            if ($route->getName() && str_starts_with($route->uri(), 'api/')) {
                $method = $route->methods()[0] ?? 'GET';
                $uri = $route->uri();
                $name = $route->getName();

                // Skip if it's a parameterized route without example
                if (str_contains($uri, '{')) {
                    continue;
                }

                $items[] = [
                    'name' => $this->formatRouteName($name),
                    'request' => [
                        'method' => $method,
                        'header' => [
                            [
                                'key' => 'Accept',
                                'value' => 'application/json',
                                'type' => 'text'
                            ],
                            [
                                'key' => 'Content-Type',
                                'value' => 'application/json',
                                'type' => 'text'
                            ]
                        ],
                        'url' => [
                            'raw' => "{$baseUrl}/{$uri}",
                            'host' => [$baseUrl],
                            'path' => explode('/', $uri)
                        ],
                        'description' => "API endpoint: {$name}"
                    ]
                ];
            }
        }

        return [
            'info' => [
                'name' => $collectionName,
                'description' => "Auto-generated collection for {$collectionName}",
                'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json'
            ],
            'item' => $items
        ];
    }

    /**
     * Format route name for Postman
     */
    private function formatRouteName(string $name): string
    {
        return ucwords(str_replace(['.', '-', '_'], ' ', $name));
    }
}

