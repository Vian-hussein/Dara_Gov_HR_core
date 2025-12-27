<?php

namespace App\Http\Controllers;

use App\Services\TrelloService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;

class TrelloController extends Controller
{
    public function __construct(
        private TrelloService $trelloService
    ) {}

    /**
     * Get all boards
     */
    public function getBoards(): JsonResponse
    {
        $boards = $this->trelloService->getBoards();
        return response()->json($boards);
    }

    /**
     * Get lists from a board
     */
    public function getLists(Request $request): JsonResponse
    {
        $request->validate([
            'board_id' => 'required|string',
        ]);

        $lists = $this->trelloService->getLists($request->board_id);
        return response()->json($lists);
    }

    /**
     * Get cards from a list
     */
    public function getCards(Request $request): JsonResponse
    {
        $request->validate([
            'list_id' => 'required|string',
        ]);

        $cards = $this->trelloService->getCards($request->list_id);
        return response()->json($cards);
    }

    /**
     * Create a card
     */
    public function createCard(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'list_id' => 'required|string',
            'due_date' => 'nullable|date',
            'labels' => 'nullable|array',
            'member_ids' => 'nullable|array',
        ]);

        $cardData = [
            'name' => $validated['name'],
            'description' => $validated['description'] ?? '',
            'list_id' => $validated['list_id'],
            'due_date' => isset($validated['due_date']) ? date('c', strtotime($validated['due_date'])) : null,
            'labels' => $validated['labels'] ?? [],
            'member_ids' => $validated['member_ids'] ?? [],
        ];

        $card = $this->trelloService->createCard($cardData);

        if ($card) {
            return response()->json($card, 201);
        }

        return response()->json([
            'error' => 'Failed to create Trello card'
        ], 500);
    }

    /**
     * Add comment to a card
     */
    public function addComment(Request $request, string $cardId): JsonResponse
    {
        $validated = $request->validate([
            'comment' => 'required|string',
        ]);

        $result = $this->trelloService->addComment($cardId, $validated['comment']);

        if ($result) {
            return response()->json($result);
        }

        return response()->json([
            'error' => 'Failed to add comment'
        ], 500);
    }

    /**
     * Move card to a different list
     */
    public function moveCard(Request $request, string $cardId): JsonResponse
    {
        $validated = $request->validate([
            'list_id' => 'required|string',
        ]);

        $success = $this->trelloService->moveCard($cardId, $validated['list_id']);

        if ($success) {
            return response()->json(['message' => 'Card moved successfully']);
        }

        return response()->json([
            'error' => 'Failed to move card'
        ], 500);
    }
}

