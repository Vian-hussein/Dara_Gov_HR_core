<?php

namespace App\Console\Commands;

use App\Services\PostmanService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class PostmanSync extends Command
{
    protected $signature = 'postman:sync 
                            {--collection= : Collection name}
                            {--base-url= : Base URL (default: {{base_url}})}
                            {--workspace= : Workspace name to create collection in}
                            {--export : Export to JSON file instead of syncing to Postman}
                            {--file= : Output file path for export}';

    protected $description = 'Sync Laravel API routes to Postman collection';

    public function handle(PostmanService $postmanService): int
    {
        $collectionName = $this->option('collection') ?? 'HR Management System API';
        $baseUrl = $this->option('base-url') ?? '{{base_url}}';
        $export = $this->option('export');
        $filePath = $this->option('file') ?? "documentations/{$collectionName}_Postman_Collection.json";

        // Check if API key is configured
        if (empty(config('services.postman.api_key')) && !$export) {
            $this->error('❌ Postman API key not configured!');
            $this->warn('Add POSTMAN_API_KEY to your .env file or use --export flag to generate JSON file');
            return Command::FAILURE;
        }

        $this->info("📦 Generating Postman collection: {$collectionName}");
        $this->newLine();

        // Generate collection from routes
        $collection = $postmanService->generateCollectionFromRoutes($collectionName, $baseUrl);

        if ($export) {
            // Export to JSON file
            $json = json_encode($collection, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
            
            // Ensure directory exists
            $directory = dirname($filePath);
            if (!File::exists($directory)) {
                File::makeDirectory($directory, 0755, true);
            }

            File::put($filePath, $json);
            
            $this->info("✅ Collection exported to: {$filePath}");
            $this->line("   Total endpoints: " . count($collection['item']));
            return Command::SUCCESS;
        }

        // Sync to Postman
        $this->info('🔄 Syncing to Postman...');
        
        // Check for workspace
        $workspaceName = $this->option('workspace');
        $workspaceId = null;
        
        if ($workspaceName) {
            $this->info("🔍 Looking for workspace: {$workspaceName}");
            $workspace = $postmanService->findWorkspaceByName($workspaceName);
            
            if ($workspace) {
                $workspaceId = $workspace['id'];
                $this->info("✅ Found workspace: {$workspaceName} (ID: {$workspaceId})");
            } else {
                $this->warn("⚠️  Workspace '{$workspaceName}' not found. Available workspaces:");
                $workspaces = $postmanService->getWorkspaces();
                foreach ($workspaces as $ws) {
                    $this->line("   - {$ws['name']} (ID: {$ws['id']})");
                }
                $this->warn("   Creating collection without workspace...");
            }
        }
        
        // Check if collection exists
        $collections = $postmanService->getCollections();
        $existingCollection = collect($collections)->firstWhere('name', $collectionName);

        if ($existingCollection) {
            $this->info("📝 Updating existing collection: {$existingCollection['id']}");
            $result = $postmanService->updateCollection($existingCollection['id'], $collection, $workspaceId);
            
            if ($result) {
                $this->info("✅ Collection updated successfully!");
                $this->line("   Collection ID: {$existingCollection['id']}");
                if ($workspaceId) {
                    $this->line("   Workspace: {$workspaceName}");
                }
                $this->line("   Total endpoints: " . count($collection['item']));
                return Command::SUCCESS;
            }
        } else {
            $this->info("➕ Creating new collection...");
            if ($workspaceId) {
                $this->line("   In workspace: {$workspaceName}");
            }
            $result = $postmanService->createCollection($collection, $workspaceId);
            
            if ($result) {
                $collectionId = $result['collection']['id'] ?? null;
                $this->info("✅ Collection created successfully!");
                $this->line("   Collection ID: {$collectionId}");
                if ($workspaceId) {
                    $this->line("   Workspace: {$workspaceName}");
                }
                $this->line("   Total endpoints: " . count($collection['item']));
                $this->line("   View at: https://web.postman.co/workspace/{$workspaceId}/collection/{$collectionId}");
                return Command::SUCCESS;
            }
        }

        $this->error("❌ Failed to sync collection");
        return Command::FAILURE;
    }
}

