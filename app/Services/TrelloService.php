<?php

namespace App\Services;

use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Exception;

class TrelloService
{
    private string $apiKey;
    private string $apiToken;
    private string $baseUrl = 'https://api.trello.com/1';

    public function __construct()
    {
        $this->apiKey = config('services.trello.key', '');
        $this->apiToken = config('services.trello.token', '');
    }

    /**
     * Create a card on Trello
     */
    public function createCard(array $data): ?array
    {
        try {
            $response = Http::post("{$this->baseUrl}/cards", [
                'key' => $this->apiKey,
                'token' => $this->apiToken,
                'name' => $data['name'],
                'desc' => $data['description'] ?? '',
                'idList' => $data['list_id'],
                'pos' => $data['position'] ?? 'top',
                'due' => $data['due_date'] ?? null,
                'labels' => $data['labels'] ?? [],
                'idMembers' => $data['member_ids'] ?? [],
            ]);

            if ($response->successful()) {
                Log::info('Trello card created', ['card_id' => $response->json()['id']]);
                return $response->json();
            }

            Log::error('Failed to create Trello card', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return null;
        } catch (Exception $e) {
            Log::error('Trello API error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Update a Trello card
     */
    public function updateCard(string $cardId, array $data): ?array
    {
        try {
            $params = array_merge([
                'key' => $this->apiKey,
                'token' => $this->apiToken,
            ], $data);

            $response = Http::put("{$this->baseUrl}/cards/{$cardId}", $params);

            if ($response->successful()) {
                return $response->json();
            }

            Log::error('Failed to update Trello card', [
                'card_id' => $cardId,
                'status' => $response->status()
            ]);

            return null;
        } catch (Exception $e) {
            Log::error('Trello API error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Add a comment to a Trello card
     */
    public function addComment(string $cardId, string $comment): ?array
    {
        try {
            $response = Http::post("{$this->baseUrl}/cards/{$cardId}/actions/comments", [
                'key' => $this->apiKey,
                'token' => $this->apiToken,
                'text' => $comment,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (Exception $e) {
            Log::error('Trello API error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Get all boards
     */
    public function getBoards(): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/members/me/boards", [
                'key' => $this->apiKey,
                'token' => $this->apiToken,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return [];
        } catch (Exception $e) {
            Log::error('Trello API error', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get lists from a board
     */
    public function getLists(string $boardId): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/boards/{$boardId}/lists", [
                'key' => $this->apiKey,
                'token' => $this->apiToken,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return [];
        } catch (Exception $e) {
            Log::error('Trello API error', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Get cards from a list
     */
    public function getCards(string $listId): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/lists/{$listId}/cards", [
                'key' => $this->apiKey,
                'token' => $this->apiToken,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return [];
        } catch (Exception $e) {
            Log::error('Trello API error', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Move a card to a different list
     */
    public function moveCard(string $cardId, string $listId): bool
    {
        try {
            $response = Http::put("{$this->baseUrl}/cards/{$cardId}", [
                'key' => $this->apiKey,
                'token' => $this->apiToken,
                'idList' => $listId,
            ]);

            return $response->successful();
        } catch (Exception $e) {
            Log::error('Trello API error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Add a label to a card
     */
    public function addLabel(string $cardId, string $labelId): bool
    {
        try {
            $response = Http::post("{$this->baseUrl}/cards/{$cardId}/idLabels", [
                'key' => $this->apiKey,
                'token' => $this->apiToken,
                'value' => $labelId,
            ]);

            return $response->successful();
        } catch (Exception $e) {
            Log::error('Trello API error', ['error' => $e->getMessage()]);
            return false;
        }
    }

    /**
     * Get board labels
     */
    public function getBoardLabels(string $boardId): array
    {
        try {
            $response = Http::get("{$this->baseUrl}/boards/{$boardId}/labels", [
                'key' => $this->apiKey,
                'token' => $this->apiToken,
            ]);

            if ($response->successful()) {
                return $response->json();
            }

            return [];
        } catch (Exception $e) {
            Log::error('Trello API error', ['error' => $e->getMessage()]);
            return [];
        }
    }

    /**
     * Create a new list on a board
     */
    public function createList(string $boardId, string $name, int $position = 0): ?array
    {
        try {
            $response = Http::post("{$this->baseUrl}/lists", [
                'key' => $this->apiKey,
                'token' => $this->apiToken,
                'name' => $name,
                'idBoard' => $boardId,
                'pos' => $position,
            ]);

            if ($response->successful()) {
                Log::info('Trello list created', ['list_id' => $response->json()['id']]);
                return $response->json();
            }

            Log::error('Failed to create Trello list', [
                'status' => $response->status(),
                'body' => $response->body()
            ]);

            return null;
        } catch (Exception $e) {
            Log::error('Trello API error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Update a list
     */
    public function updateList(string $listId, array $data): ?array
    {
        try {
            $params = array_merge([
                'key' => $this->apiKey,
                'token' => $this->apiToken,
            ], $data);

            $response = Http::put("{$this->baseUrl}/lists/{$listId}", $params);

            if ($response->successful()) {
                return $response->json();
            }

            return null;
        } catch (Exception $e) {
            Log::error('Trello API error', ['error' => $e->getMessage()]);
            return null;
        }
    }

    /**
     * Archive/close a list
     */
    public function archiveList(string $listId): bool
    {
        try {
            $response = Http::put("{$this->baseUrl}/lists/{$listId}/closed", [
                'key' => $this->apiKey,
                'token' => $this->apiToken,
                'value' => 'true',
            ]);

            return $response->successful();
        } catch (Exception $e) {
            Log::error('Trello API error', ['error' => $e->getMessage()]);
            return false;
        }
    }
}

