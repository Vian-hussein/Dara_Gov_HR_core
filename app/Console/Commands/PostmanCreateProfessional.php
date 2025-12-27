<?php

namespace App\Console\Commands;

use App\Services\PostmanService;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\File;

class PostmanCreateProfessional extends Command
{
    protected $signature = 'postman:create-professional 
                            {--collection= : Collection name}
                            {--workspace= : Workspace name}
                            {--base-url= : Base URL}
                            {--delete-demo : Delete demo collection first}';

    protected $description = 'Create a professional Postman collection organized by entity folders with documentation';

    private PostmanService $postman;
    private array $entityFolders = [];

    public function handle(PostmanService $postmanService): int
    {
        $this->postman = $postmanService;
        $collectionName = $this->option('collection') ?? 'HR Management System API';
        $workspaceName = $this->option('workspace') ?? 'HR_GOV';
        $baseUrl = $this->option('base-url') ?? '{{base_url}}';

        // Check API key
        if (empty(config('services.postman.api_key'))) {
            $this->error('❌ Postman API key not configured!');
            return Command::FAILURE;
        }

        $this->info("🏗️  Creating professional Postman collection: {$collectionName}");
        $this->newLine();

        // Find workspace
        $workspace = $this->postman->findWorkspaceByName($workspaceName);
        if (!$workspace) {
            $this->error("❌ Workspace '{$workspaceName}' not found!");
            return Command::FAILURE;
        }
        $workspaceId = $workspace['id'];
        $this->info("✅ Found workspace: {$workspaceName}");

        // Delete demo collection if requested
        if ($this->option('delete-demo')) {
            $this->deleteDemoCollection($workspaceId);
        }

        // Generate professional collection
        $collection = $this->generateProfessionalCollection($collectionName, $baseUrl);

        // Create collection
        $this->info("📦 Creating collection in workspace...");
        $result = $this->postman->createCollection($collection, $workspaceId);

        if ($result) {
            $collectionId = $result['collection']['id'] ?? null;
            $this->info("✅ Professional collection created successfully!");
            $this->line("   Collection ID: {$collectionId}");
            $this->line("   Workspace: {$workspaceName}");
            $this->line("   Total folders: " . count($this->entityFolders));
            $this->line("   View at: https://web.postman.co/workspace/{$workspaceId}/collection/{$collectionId}");
            return Command::SUCCESS;
        }

        $this->error("❌ Failed to create collection");
        return Command::FAILURE;
    }

    private function deleteDemoCollection(string $workspaceId): void
    {
        $this->info("🗑️  Looking for demo collection to delete...");
        $collections = $this->postman->getCollections();
        $demoCollection = collect($collections)->first(function ($collection) {
            return str_contains(strtolower($collection['name']), 'demo');
        });

        if ($demoCollection) {
            $this->line("   Found: {$demoCollection['name']}");
            if ($this->postman->deleteCollection($demoCollection['id'])) {
                $this->info("   ✅ Deleted demo collection");
            } else {
                $this->warn("   ⚠️  Failed to delete demo collection");
            }
        } else {
            $this->line("   ℹ️  No demo collection found");
        }
        $this->newLine();
    }

    private function generateProfessionalCollection(string $collectionName, string $baseUrl): array
    {
        $routes = \Illuminate\Support\Facades\Route::getRoutes();
        $folders = [];

        // Define entity mappings
        $entityMappings = $this->getEntityMappings();

        foreach ($entityMappings as $entity => $config) {
            $folderItems = [];
            $routesForEntity = [];

            // Collect routes for this entity
            foreach ($routes as $route) {
                $uri = $route->uri();
                $name = $route->getName();
                
                if (!$name || !str_starts_with($uri, 'api/')) {
                    continue;
                }

                // Check if route belongs to this entity
                $belongsToEntity = false;
                foreach ($config['patterns'] as $pattern) {
                    if (str_contains($uri, $pattern) || str_contains($name, $pattern)) {
                        $belongsToEntity = true;
                        break;
                    }
                }

                if ($belongsToEntity) {
                    $method = $route->methods()[0] ?? 'GET';
                    $routesForEntity[] = [
                        'name' => $name,
                        'method' => $method,
                        'uri' => $uri,
                        'route' => $route,
                    ];
                }
            }

            // Create folder items
            foreach ($routesForEntity as $routeData) {
                $requestName = $this->formatRequestName($routeData['name'], $routeData['method']);
                
                $folderItems[] = [
                    'name' => $requestName,
                    'request' => [
                        'method' => $routeData['method'],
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
                            'raw' => "{$baseUrl}/{$routeData['uri']}",
                            'host' => [$baseUrl],
                            'path' => explode('/', $routeData['uri'])
                        ],
                        'description' => $this->getRouteDescription($routeData['name'], $entity)
                    ]
                ];
            }

            if (!empty($folderItems)) {
                // Add documentation to folder
                $documentation = $this->getEntityDocumentation($entity);
                
                $folders[] = [
                    'name' => $config['name'],
                    'description' => $documentation,
                    'item' => $folderItems
                ];

                $this->entityFolders[] = $config['name'];
                $this->line("   ✅ Created folder: {$config['name']} (" . count($folderItems) . " endpoints)");
            }
        }

        return [
            'info' => [
                'name' => $collectionName,
                'description' => "Professional API collection for HR Management System organized by entities with documentation.",
                'schema' => 'https://schema.getpostman.com/json/collection/v2.1.0/collection.json'
            ],
            'item' => $folders
        ];
    }

    private function getEntityMappings(): array
    {
        return [
            'departments' => [
                'name' => '📁 Departments',
                'patterns' => ['departments', 'department'],
            ],
            'department-types' => [
                'name' => '📁 Department Types',
                'patterns' => ['department-types', 'department-type'],
            ],
            'offices' => [
                'name' => '📁 Offices',
                'patterns' => ['offices', 'office'],
            ],
            'positions' => [
                'name' => '📁 Positions',
                'patterns' => ['positions', 'position'],
            ],
            'employees' => [
                'name' => '📁 Employees',
                'patterns' => ['employees', 'employee'],
            ],
            'employee-positions' => [
                'name' => '📁 Employee Positions',
                'patterns' => ['employee-positions', 'employee-position'],
            ],
            'assignment-types' => [
                'name' => '📁 Assignment Types',
                'patterns' => ['assignment-types', 'assignment-type'],
            ],
            'leave-types' => [
                'name' => '📁 Leave Types',
                'patterns' => ['leave-types', 'leave-type'],
            ],
            'leave-requests' => [
                'name' => '📁 Leave Requests',
                'patterns' => ['leave-requests', 'leave-request'],
            ],
            'employee-leave-balances' => [
                'name' => '📁 Employee Leave Balances',
                'patterns' => ['employee-leave-balances', 'employee-leave-balance'],
            ],
            'attendances' => [
                'name' => '📁 Attendance',
                'patterns' => ['attendances', 'attendance'],
            ],
            'holidays' => [
                'name' => '📁 Holidays',
                'patterns' => ['holidays', 'holiday'],
            ],
            'work-schedules' => [
                'name' => '📁 Work Schedules',
                'patterns' => ['work-schedules', 'work-schedule'],
            ],
            'classifications' => [
                'name' => '📁 Classifications',
                'patterns' => ['classifications', 'classification'],
            ],
            'certificates' => [
                'name' => '📁 Certificates',
                'patterns' => ['certificates', 'certificate'],
            ],
            'languages' => [
                'name' => '📁 Languages',
                'patterns' => ['languages', 'language'],
            ],
            'bank-accounts' => [
                'name' => '📁 Bank Accounts',
                'patterns' => ['bank-accounts', 'bank-account'],
            ],
            'addresses' => [
                'name' => '📁 Addresses',
                'patterns' => ['addresses', 'address'],
            ],
            'contacts' => [
                'name' => '📁 Contacts',
                'patterns' => ['contacts', 'contact'],
            ],
            'trello' => [
                'name' => '📁 Trello Integration',
                'patterns' => ['trello'],
            ],
            'schema' => [
                'name' => '📁 Schema Visualizer',
                'patterns' => ['schema'],
            ],
        ];
    }

    private function getEntityDocumentation(string $entity): string
    {
        // Try different documentation file patterns
        $possiblePaths = [
            "documentations/{$entity}_API_Documentation.md",
            "documentations/" . str_replace('-', '_', $entity) . "_API_Documentation.md",
            "documentations/" . ucfirst(str_replace('-', '', $entity)) . "_API_Documentation.md",
        ];

        foreach ($possiblePaths as $docPath) {
            if (File::exists($docPath)) {
                $content = File::get($docPath);
                
                // Extract meaningful content (skip import instructions, focus on API docs)
                $lines = explode("\n", $content);
                $description = [];
                $skipSections = ['Importing into Postman', 'Setting Up Environment', '## Import'];
                $inSkipSection = false;
                
                foreach ($lines as $line) {
                    // Skip import/setup sections
                    foreach ($skipSections as $skip) {
                        if (str_contains($line, $skip)) {
                            $inSkipSection = true;
                            break;
                        }
                    }
                    
                    if ($inSkipSection && (str_starts_with($line, '##') || str_starts_with($line, '---'))) {
                        $inSkipSection = false;
                    }
                    
                    if (!$inSkipSection) {
                        // Include title and first meaningful paragraphs
                        if (str_starts_with($line, '#') || str_starts_with($line, '##')) {
                            $description[] = $line;
                        } elseif (trim($line) && !str_starts_with($line, '```')) {
                            $description[] = $line;
                            if (count($description) > 30) break; // Limit length
                        }
                    }
                }
                
                $doc = implode("\n", array_slice($description, 0, 25));
                return !empty($doc) ? $doc : "API documentation for {$entity}";
            }
        }

        // Fallback: Try to find any related documentation
        $allDocs = File::glob("documentations/*{$entity}*.md");
        if (!empty($allDocs)) {
            $content = File::get($allDocs[0]);
            $preview = substr($content, 0, 500);
            return $preview . (strlen($content) > 500 ? '...' : '');
        }

        return "Complete API endpoints for {$entity} management.\n\nThis folder contains all CRUD operations and related endpoints for {$entity}.";
    }

    private function getRouteDescription(string $routeName, string $entity): string
    {
        return "API endpoint: {$routeName}\n\nEntity: {$entity}";
    }

    private function formatRequestName(string $name, string $method): string
    {
        // Format: "GET All Departments" or "POST Create Department"
        $formatted = ucwords(str_replace(['.', '-', '_'], ' ', $name));
        
        $methodMap = [
            'GET' => 'Get',
            'POST' => 'Create',
            'PUT' => 'Update',
            'PATCH' => 'Update',
            'DELETE' => 'Delete',
        ];

        $methodLabel = $methodMap[$method] ?? $method;
        
        // Extract entity name
        $parts = explode(' ', $formatted);
        $entityName = end($parts);
        
        return "{$methodLabel} {$entityName}";
    }
}

