<?php

namespace App\Console\Commands;

use App\Services\TrelloService;
use Illuminate\Console\Command;

class SyncToTrello extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'trello:sync 
                            {--board= : Trello Board ID}
                            {--list= : Trello List ID}
                            {--name= : Card name}
                            {--desc= : Card description}
                            {--due= : Due date (YYYY-MM-DD)}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Create or sync data to Trello';

    /**
     * Execute the console command.
     */
    public function handle(TrelloService $trelloService): int
    {
        $boardId = $this->option('board');
        $listId = $this->option('list');
        $name = $this->option('name');
        $desc = $this->option('desc');
        $due = $this->option('due');

        // If no board/list provided, show available options
        if (!$boardId || !$listId) {
            $this->info('Available Boards:');
            $boards = $trelloService->getBoards();
            
            foreach ($boards as $board) {
                $this->line("  - {$board['name']} (ID: {$board['id']})");
                
                if ($boardId && $board['id'] === $boardId) {
                    $this->info('  Lists:');
                    $lists = $trelloService->getLists($boardId);
                    foreach ($lists as $list) {
                        $this->line("    - {$list['name']} (ID: {$list['id']})");
                    }
                }
            }
            
            if (!$boardId) {
                $this->warn('Please provide --board and --list options');
                return Command::FAILURE;
            }
        }

        // Create card if name provided
        if ($name && $listId) {
            $cardData = [
                'name' => $name,
                'description' => $desc ?? '',
                'list_id' => $listId,
                'due_date' => $due ? date('c', strtotime($due)) : null,
            ];

            $card = $trelloService->createCard($cardData);

            if ($card) {
                $this->info("✅ Card created successfully!");
                $this->line("Card ID: {$card['id']}");
                $this->line("Card URL: {$card['url']}");
                return Command::SUCCESS;
            } else {
                $this->error("❌ Failed to create card");
                return Command::FAILURE;
            }
        }

        $this->warn('Please provide --name option to create a card');
        return Command::FAILURE;
    }
}

