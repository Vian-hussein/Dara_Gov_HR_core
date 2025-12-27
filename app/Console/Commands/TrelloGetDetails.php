<?php

namespace App\Console\Commands;

use App\Services\TrelloService;
use Illuminate\Console\Command;

class TrelloGetDetails extends Command
{
    protected $signature = 'trello:details {--board= : Board ID to get details}';
    protected $description = 'Get detailed information about a Trello board';

    public function handle(TrelloService $trelloService): int
    {
        $boardId = $this->option('board') ?? config('services.trello.board_id');
        
        if (!$boardId) {
            $this->error('Please provide --board option or set TRELLO_BOARD_ID in .env');
            return Command::FAILURE;
        }

        $this->info("📋 Getting details for board: {$boardId}");
        $this->newLine();

        $lists = $trelloService->getLists($boardId);
        
        if (empty($lists)) {
            $this->error('No lists found or invalid board ID');
            return Command::FAILURE;
        }

        foreach ($lists as $list) {
            $this->line("━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━");
            $this->info("📝 List: {$list['name']}");
            $this->line("   ID: {$list['id']}");
            
            $cards = $trelloService->getCards($list['id']);
            $this->line("   Cards: " . count($cards));
            
            if (!empty($cards)) {
                foreach ($cards as $card) {
                    $this->line("      • {$card['name']}");
                    if (!empty($card['desc'])) {
                        $desc = substr($card['desc'], 0, 100);
                        $this->line("        " . str_replace("\n", " ", $desc) . (strlen($card['desc']) > 100 ? '...' : ''));
                    }
                    if ($card['due']) {
                        $this->line("        ⏰ Due: " . date('Y-m-d', strtotime($card['due'])));
                    }
                    $this->line("        🔗 {$card['url']}");
                }
            }
            $this->newLine();
        }

        return Command::SUCCESS;
    }
}

