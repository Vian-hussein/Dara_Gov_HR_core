<?php

namespace App\Console\Commands;

use App\Services\TrelloService;
use Illuminate\Console\Command;

class TrelloOrganizeBoard extends Command
{
    protected $signature = 'trello:organize {--board= : Board ID} {--dry-run : Show what would be done without making changes}';
    protected $description = 'Organize Trello board to be professional and compliant with HR Management System project';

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

        $this->info('🎯 Organizing Trello Board for HR Management System');
        $this->info("Board ID: {$this->boardId}");
        $this->newLine();

        if ($this->dryRun) {
            $this->warn('🔍 DRY RUN MODE - No changes will be made');
            $this->newLine();
        }

        // Step 1: Create professional lists structure
        $this->createProfessionalLists();

        // Step 2: Create project roadmap cards
        $this->createProjectRoadmap();

        // Step 3: Organize existing tasks
        $this->organizeExistingTasks();

        // Step 4: Create module-based task cards
        $this->createModuleTasks();

        $this->newLine();
        $this->info('✅ Board organization complete!');
        $this->info('📋 View your board at: https://trello.com/b/' . substr($this->boardId, 0, 8));

        return Command::SUCCESS;
    }

    private function createProfessionalLists(): void
    {
        $this->info('📋 Step 1: Creating professional list structure...');

        $professionalLists = [
            '📊 Project Overview',
            '🎯 Backlog',
            '🚀 In Progress',
            '👀 Code Review',
            '✅ Done',
            '🐛 Bugs & Issues',
            '📚 Documentation',
        ];

        $lists = $this->trello->getLists($this->boardId);
        $existingListNames = array_column($lists, 'name');

        $position = 0;
        foreach ($professionalLists as $listName) {
            if (!in_array($listName, $existingListNames)) {
                if (!$this->dryRun) {
                    $result = $this->trello->createList($this->boardId, $listName, $position);
                    if ($result) {
                        $this->line("   ✅ Created list: {$listName}");
                    } else {
                        $this->warn("   ⚠️  Failed to create list: {$listName}");
                    }
                } else {
                    $this->line("   ➕ Would create list: {$listName}");
                }
            } else {
                $this->line("   ✓ List '{$listName}' already exists");
            }
            $position += 65535; // Trello position increment
        }

        $this->newLine();
    }

    private function createProjectRoadmap(): void
    {
        $this->info('🗺️  Step 2: Creating project roadmap cards...');

        $roadmapCards = [
            [
                'name' => '📋 Project Roadmap - HR Management System',
                'description' => $this->getProjectRoadmapDescription(),
                'list' => '📊 Project Overview',
            ],
            [
                'name' => '✅ Completed Features',
                'description' => $this->getCompletedFeaturesDescription(),
                'list' => '📊 Project Overview',
            ],
            [
                'name' => '🚧 In Progress Features',
                'description' => $this->getInProgressFeaturesDescription(),
                'list' => '📊 Project Overview',
            ],
        ];

        foreach ($roadmapCards as $card) {
            $listId = $this->findListIdByName($card['list']);
            if ($listId) {
                if (!$this->dryRun) {
                    $result = $this->trello->createCard([
                        'name' => $card['name'],
                        'description' => $card['description'],
                        'list_id' => $listId,
                    ]);
                    if ($result) {
                        $this->line("   ✅ Created: {$card['name']}");
                    }
                } else {
                    $this->line("   ➕ Would create: {$card['name']} in {$card['list']}");
                }
            } else {
                $this->warn("   ⚠️  List '{$card['list']}' not found. Create it first.");
            }
        }

        $this->newLine();
    }

    private function organizeExistingTasks(): void
    {
        $this->info('🔄 Step 3: Organizing existing tasks...');

        $taskMappings = [
            'insure laravel standard' => [
                'new_name' => '✅ Ensure Laravel Coding Standards',
                'new_description' => "**Priority: High**\n\nEnsure the entire project meets Laravel best practices and coding standards:\n\n- [ ] PSR-12 coding standards\n- [ ] Form Request validation\n- [ ] Unified response format\n- [ ] Proper error handling\n- [ ] Code documentation\n- [ ] Unit/Feature tests\n\n**Module:** Code Quality\n**Estimated Time:** 2-3 days",
                'target_list' => '🎯 Backlog',
            ],
            'laravel media' => [
                'new_name' => '📎 Integrate Laravel Media Library (Spatie)',
                'new_description' => "**Priority: Medium**\n\nInstall and configure Spatie Laravel Media Library for handling file uploads:\n\n- [ ] Install spatie/laravel-medialibrary\n- [ ] Configure media disk\n- [ ] Create media models\n- [ ] Implement file upload endpoints\n- [ ] Add file validation\n- [ ] Test file operations\n\n**Module:** File Management\n**Estimated Time:** 1-2 days",
                'target_list' => '🎯 Backlog',
            ],
            'departments enhance' => [
                'new_name' => '🔧 Enhance Department Controller',
                'new_description' => "**Priority: High**\n\nRefactor DepartmentController to meet Laravel standards:\n\n- [ ] Create FormRequest classes for validation\n- [ ] Implement unified response format\n- [ ] Add proper error handling\n- [ ] Add API documentation\n- [ ] Write unit tests\n- [ ] Update API documentation\n\n**Module:** Core HR\n**Estimated Time:** 1 day",
                'target_list' => '🚀 In Progress',
            ],
        ];

        $lists = $this->trello->getLists($this->boardId);
        $todoListId = '6942b33f0be8bae5bf0184dd'; // to_do list ID

        foreach ($taskMappings as $oldName => $mapping) {
            $cards = $this->trello->getCards($todoListId);
            $card = collect($cards)->firstWhere('name', $oldName);

            if ($card) {
                $targetListId = $this->findListIdByName($mapping['target_list']) ?? $todoListId;

                if (!$this->dryRun) {
                    // Update card name and description
                    $this->trello->updateCard($card['id'], [
                        'name' => $mapping['new_name'],
                        'desc' => $mapping['new_description'],
                    ]);

                    // Move to target list if different
                    if ($targetListId !== $todoListId) {
                        $this->trello->moveCard($card['id'], $targetListId);
                    }

                    $this->line("   ✅ Updated: {$mapping['new_name']}");
                } else {
                    $this->line("   🔄 Would update: {$oldName} → {$mapping['new_name']}");
                    $this->line("      Move to: {$mapping['target_list']}");
                }
            }
        }

        $this->newLine();
    }

    private function createModuleTasks(): void
    {
        $this->info('📦 Step 4: Creating module-based task cards...');

        $moduleTasks = [
            [
                'name' => '👥 Employee Management Module - Enhancements',
                'description' => $this->getEmployeeModuleTasks(),
                'list' => '🎯 Backlog',
            ],
            [
                'name' => '📅 Attendance System - Improvements',
                'description' => $this->getAttendanceModuleTasks(),
                'list' => '🎯 Backlog',
            ],
            [
                'name' => '🏖️ Leave Management - Feature Complete',
                'description' => $this->getLeaveModuleTasks(),
                'list' => '🎯 Backlog',
            ],
            [
                'name' => '💰 Payroll Module - Implementation',
                'description' => $this->getPayrollModuleTasks(),
                'list' => '🎯 Backlog',
            ],
            [
                'name' => '📊 Reporting & Analytics',
                'description' => $this->getReportingTasks(),
                'list' => '🎯 Backlog',
            ],
        ];

        foreach ($moduleTasks as $task) {
            $listId = $this->findListIdByName($task['list']) ?? '6942b33f0be8bae5bf0184dd';
            
            if (!$this->dryRun) {
                $result = $this->trello->createCard([
                    'name' => $task['name'],
                    'description' => $task['description'],
                    'list_id' => $listId,
                ]);
                if ($result) {
                    $this->line("   ✅ Created: {$task['name']}");
                }
            } else {
                $this->line("   ➕ Would create: {$task['name']}");
            }
        }

        $this->newLine();
    }

    private function findListIdByName(string $listName): ?string
    {
        $lists = $this->trello->getLists($this->boardId);
        $list = collect($lists)->firstWhere('name', $listName);
        return $list ? $list['id'] : null;
    }

    private function getProjectRoadmapDescription(): string
    {
        return <<<DESC
# 🏛️ HR Management System - Daraa Government

## Project Overview
A comprehensive full-stack HR Management System for Daraa, Syria Government.

**Tech Stack:**
- Backend: Laravel 11 + MySQL
- Frontend: React 18 + Tailwind CSS
- API: RESTful (250+ endpoints)

**Repository:** https://github.com/mohamedmasalma/Dara_Gov_HR_core

## Project Status
- ✅ Database Schema (50+ tables)
- ✅ 36 Controllers with CRUD operations
- ✅ Attendance Tracking System
- ✅ Leave Management Workflow
- ✅ React UI Dashboard
- 🚧 Additional UI Pages
- 📋 Reporting & Analytics

## Key Modules
1. Employee Management
2. Attendance & Time Tracking
3. Leave Management
4. Payroll & Compensation
5. Performance Management
6. Document Management
DESC;
    }

    private function getCompletedFeaturesDescription(): string
    {
        return <<<DESC
## ✅ Completed Features

### Backend
- [x] Complete database schema (50+ tables)
- [x] 36 Models with relationships
- [x] 36 Controllers with full CRUD
- [x] Attendance tracking system
- [x] Leave request workflow
- [x] Holiday management
- [x] Employee position management
- [x] API documentation

### Frontend
- [x] React dashboard
- [x] Employee management UI
- [x] Department management UI
- [x] Bilingual support (Arabic/English)
- [x] Responsive design

### Integration
- [x] Trello integration
- [x] GitHub repository setup
- [x] Team collaboration workflow
DESC;
    }

    private function getInProgressFeaturesDescription(): string
    {
        return <<<DESC
## 🚧 In Progress

- [ ] Department controller enhancements
- [ ] Laravel media library integration
- [ ] Code quality improvements
- [ ] Additional UI pages
- [ ] Unit/Feature tests
DESC;
    }

    private function getEmployeeModuleTasks(): string
    {
        return <<<DESC
**Module:** Employee Management

## Tasks
- [ ] Employee search and filtering enhancements
- [ ] Bulk employee operations
- [ ] Employee document upload
- [ ] Employee photo management
- [ ] Employee history tracking
- [ ] Export employee data (Excel/PDF)
- [ ] Employee performance dashboard

**Priority:** High
**Estimated Time:** 1-2 weeks
DESC;
    }

    private function getAttendanceModuleTasks(): string
    {
        return <<<DESC
**Module:** Attendance & Time Tracking

## Tasks
- [ ] Attendance reports and analytics
- [ ] Attendance calendar view
- [ ] Overtime calculation
- [ ] Attendance notifications
- [ ] Bulk attendance import
- [ ] Attendance export functionality
- [ ] Attendance dashboard widgets

**Priority:** High
**Estimated Time:** 1 week
DESC;
    }

    private function getLeaveModuleTasks(): string
    {
        return <<<DESC
**Module:** Leave Management

## Tasks
- [ ] Leave balance calculations
- [ ] Leave calendar integration
- [ ] Leave approval workflow UI
- [ ] Leave notifications
- [ ] Leave reports
- [ ] Leave balance alerts

**Priority:** Medium
**Estimated Time:** 1 week
DESC;
    }

    private function getPayrollModuleTasks(): string
    {
        return <<<DESC
**Module:** Payroll & Compensation

## Tasks
- [ ] Salary calculation engine
- [ ] Payroll generation
- [ ] Allowance/deduction management UI
- [ ] Payroll reports
- [ ] Salary slip generation
- [ ] Tax calculations

**Priority:** Medium
**Estimated Time:** 2-3 weeks
DESC;
    }

    private function getReportingTasks(): string
    {
        return <<<DESC
**Module:** Reporting & Analytics

## Tasks
- [ ] Dashboard analytics
- [ ] Employee reports
- [ ] Attendance reports
- [ ] Leave reports
- [ ] Payroll reports
- [ ] Custom report builder
- [ ] Report scheduling
- [ ] Export to Excel/PDF

**Priority:** Medium
**Estimated Time:** 2 weeks
DESC;
    }
}

