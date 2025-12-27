<?php

namespace App\Console\Commands;

use App\Services\TrelloService;
use Illuminate\Console\Command;

class TrelloCleanupLists extends Command
{
    protected $signature = 'trello:cleanup-lists {--board= : Board ID} {--dry-run : Show what would be done}';
    protected $description = 'Remove unnecessary duplicate lists from Trello board';

    private TrelloService $trello;
    private string $boardId;
    private bool $dryRun;

    public function handle(TrelloService $trelloService): int
    {
        $this->trello = $trelloService;
        $this->boardId = $this->option('board') ?? config('services.trello.board_id', '6942aee375c037feb71ccf73');
        $this->dryRun = $this->option('dry-run');

        if (!$this->boardId) {
            $this->error('Please provide --board option or set TRELLO_BOARD_ID in .env');
            return Command::FAILURE;
        }

        $this->info('🧹 Cleaning up unnecessary lists from Trello board');
        $this->info("Board ID: {$this->boardId}");
        $this->newLine();

        if ($this->dryRun) {
            $this->warn('🔍 DRY RUN MODE - No changes will be made');
            $this->newLine();
        }

        $lists = $this->trello->getLists($this->boardId);

        // Lists to keep (professional ones)
        $keepLists = [
            '📊 Project Overview',
            '🎯 Backlog',
            '🚀 In Progress',
            '👀 Code Review',
            '✅ Done',
            '🐛 Bugs & Issues',
            '📚 Documentation',
            'Team Info', // Keep team info
        ];

        // Lists to remove (duplicates/old)
        $removeLists = [
            'to_do list' => '🎯 Backlog', // Move cards to Backlog
            'in progress list' => '🚀 In Progress', // Move cards to In Progress
            'Review list' => '👀 Code Review', // Move cards to Code Review
            'Done list' => '✅ Done', // Move cards to Done
            'Current Projects' => '📊 Project Overview', // Move cards to Project Overview
        ];

        $this->info('📋 Step 1: Moving cards from old lists to new ones...');
        $this->newLine();

        foreach ($removeLists as $oldListName => $newListName) {
            $oldList = collect($lists)->firstWhere('name', $oldListName);
            $newList = collect($lists)->firstWhere('name', $newListName);

            if ($oldList) {
                $cards = $this->trello->getCards($oldList['id']);
                
                if (!empty($cards)) {
                    $this->line("   📦 Moving {$oldListName} → {$newListName}");
                    
                    if ($newList) {
                        foreach ($cards as $card) {
                            if (!$this->dryRun) {
                                $this->trello->moveCard($card['id'], $newList['id']);
                                $this->line("      ✅ Moved: {$card['name']}");
                            } else {
                                $this->line("      ➡️  Would move: {$card['name']}");
                            }
                        }
                    } else {
                        $this->warn("      ⚠️  Target list '{$newListName}' not found");
                    }
                } else {
                    $this->line("   ✓ {$oldListName} is empty");
                }
            }
        }

        $this->newLine();
        $this->info('🗑️  Step 2: Archiving old duplicate lists...');
        $this->newLine();

        foreach ($removeLists as $oldListName => $newListName) {
            $oldList = collect($lists)->firstWhere('name', $oldListName);
            
            if ($oldList) {
                if (!$this->dryRun) {
                    $success = $this->trello->archiveList($oldList['id']);
                    if ($success) {
                        $this->line("   ✅ Archived: {$oldListName}");
                    } else {
                        $this->error("   ❌ Failed to archive: {$oldListName}");
                    }
                } else {
                    $this->line("   🗑️  Would archive: {$oldListName}");
                }
            }
        }

        $this->newLine();
        $this->info('📊 Final board structure:');
        $this->newLine();

        $finalLists = $this->trello->getLists($this->boardId);
        foreach ($finalLists as $list) {
            if (!in_array($list['name'], array_keys($removeLists))) {
                $cardCount = count($this->trello->getCards($list['id']));
                $status = $list['closed'] ? ' (archived)' : '';
                $this->line("   • {$list['name']} - {$cardCount} cards{$status}");
            }
        }

        $this->newLine();
        $this->info('✅ Cleanup complete!');

        return Command::SUCCESS;
    }
}

