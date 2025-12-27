<?php

namespace App\Console\Commands;

use App\Services\TrelloService;
use Illuminate\Console\Command;

class TrelloGetInfo extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'trello:info';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Get Trello boards and lists information';

    /**
     * Execute the console command.
     */
    public function handle(TrelloService $trelloService): int
    {
        $this->info('🔗 Connecting to Trello...');
        $this->newLine();

        // Check if credentials are set
        if (empty(config('services.trello.key')) || empty(config('services.trello.token'))) {
            $this->error('❌ Trello credentials not configured!');
            $this->warn('Please add TRELLO_API_KEY and TRELLO_API_TOKEN to your .env file');
            return Command::FAILURE;
        }

        $this->info('✅ Credentials found');
        $this->newLine();

        // Get boards
        $this->info('📋 Fetching your Trello boards...');
        $boards = $trelloService->getBoards();

        if (empty($boards)) {
            $this->error('❌ No boards found or connection failed');
            $this->warn('Please check your API credentials');
            return Command::FAILURE;
        }

        $this->info("✅ Found " . count($boards) . " board(s):");
        $this->newLine();

        foreach ($boards as $index => $board) {
            $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
            $this->info("📌 Board #" . ($index + 1) . ": {$board['name']}");
            $this->line("   ID: {$board['id']}");
            $this->line("   URL: {$board['url']}");
            
            // Get lists for this board
            $this->line("   📝 Lists:");
            $lists = $trelloService->getLists($board['id']);
            
            if (!empty($lists)) {
                foreach ($lists as $list) {
                    $cardCount = count($trelloService->getCards($list['id']));
                    $this->line("      • {$list['name']} (ID: {$list['id']}) - {$cardCount} cards");
                }
            } else {
                $this->warn("      No lists found");
            }
            
            $this->newLine();
        }

        $this->info('━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━');
        $this->newLine();
        $this->info('💡 Tip: Use these IDs in your .env file:');
        $this->line('   TRELLO_BOARD_ID=' . $boards[0]['id']);
        if (!empty($lists)) {
            $this->line('   TRELLO_DEFAULT_LIST_ID=' . $lists[0]['id']);
        }

        return Command::SUCCESS;
    }
}

