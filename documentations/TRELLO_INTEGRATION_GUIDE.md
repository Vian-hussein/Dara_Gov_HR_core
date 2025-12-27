# Trello Integration Guide

This guide explains how to integrate your HR Management System with Trello for project management and task tracking.

## 📋 Table of Contents

1. [Setup](#setup)
2. [Getting Trello API Credentials](#getting-trello-api-credentials)
3. [Configuration](#configuration)
4. [Usage](#usage)
5. [API Endpoints](#api-endpoints)
6. [Command Line Usage](#command-line-usage)
7. [Examples](#examples)

---

## 🔧 Setup

### Step 1: Get Trello API Credentials

1. **Get API Key:**
   - Go to: https://trello.com/app-key
   - Copy your **API Key**

2. **Generate API Token:**
   - Visit: https://trello.com/1/authorize?expiration=never&scope=read,write&response_type=token&name=HR%20Management%20System&key=YOUR_API_KEY
   - Replace `YOUR_API_KEY` with your actual API key
   - Authorize the application
   - Copy the generated **Token**

### Step 2: Configure Environment Variables

Add these to your `.env` file:

```env
TRELLO_API_KEY=your_api_key_here
TRELLO_API_TOKEN=your_api_token_here
TRELLO_BOARD_ID=your_board_id_here
TRELLO_DEFAULT_LIST_ID=your_default_list_id_here
```

### Step 3: Get Board and List IDs

**Option 1: Using the API**

```bash
php artisan trello:sync --board=your_board_id
```

**Option 2: From Trello URL**

- Open your Trello board
- The URL looks like: `https://trello.com/b/BOARD_ID/board-name`
- The `BOARD_ID` is in the URL
- For List ID, you'll need to use the API or inspect the page

**Option 3: Using the API Endpoint**

```bash
# Get all boards
curl "http://localhost:8000/api/trello/boards?key=YOUR_KEY&token=YOUR_TOKEN"

# Get lists from a board
curl "http://localhost:8000/api/trello/lists?board_id=BOARD_ID"
```

---

## 🚀 Usage

### Using the Service Class

```php
use App\Services\TrelloService;

$trello = app(TrelloService::class);

// Create a card
$card = $trello->createCard([
    'name' => 'Fix attendance calculation bug',
    'description' => 'The negative minutes issue needs to be resolved',
    'list_id' => 'your_list_id',
    'due_date' => '2025-12-20',
]);

// Add a comment
$trello->addComment($card['id'], 'Working on this now');

// Move card to another list
$trello->moveCard($card['id'], 'done_list_id');
```

### Using Artisan Command

```bash
# List all boards and their lists
php artisan trello:sync --board=your_board_id

# Create a card
php artisan trello:sync \
    --board=your_board_id \
    --list=your_list_id \
    --name="Task Name" \
    --desc="Task description" \
    --due=2025-12-20
```

### Using API Endpoints

```bash
# Get all boards
GET /api/trello/boards

# Get lists from a board
GET /api/trello/lists?board_id=BOARD_ID

# Create a card
POST /api/trello/cards
{
    "name": "Task Name",
    "description": "Task description",
    "list_id": "LIST_ID",
    "due_date": "2025-12-20"
}

# Add comment to a card
POST /api/trello/cards/{cardId}/comments
{
    "comment": "This is a comment"
}

# Move card to another list
PUT /api/trello/cards/{cardId}/move
{
    "list_id": "NEW_LIST_ID"
}
```

---

## 📡 API Endpoints

### GET `/api/trello/boards`

Get all Trello boards for the authenticated user.

**Response:**
```json
[
    {
        "id": "board_id",
        "name": "Board Name",
        "url": "https://trello.com/b/..."
    }
]
```

### GET `/api/trello/lists`

Get all lists from a board.

**Query Parameters:**
- `board_id` (required): The Trello board ID

**Response:**
```json
[
    {
        "id": "list_id",
        "name": "To Do",
        "idBoard": "board_id"
    }
]
```

### GET `/api/trello/cards`

Get all cards from a list.

**Query Parameters:**
- `list_id` (required): The Trello list ID

### POST `/api/trello/cards`

Create a new Trello card.

**Request Body:**
```json
{
    "name": "Card Title",
    "description": "Card description",
    "list_id": "list_id",
    "due_date": "2025-12-20",
    "labels": ["label_id_1", "label_id_2"],
    "member_ids": ["member_id_1"]
}
```

**Response:**
```json
{
    "id": "card_id",
    "name": "Card Title",
    "url": "https://trello.com/c/...",
    "idList": "list_id"
}
```

### POST `/api/trello/cards/{cardId}/comments`

Add a comment to a card.

**Request Body:**
```json
{
    "comment": "This is a comment"
}
```

### PUT `/api/trello/cards/{cardId}/move`

Move a card to a different list.

**Request Body:**
```json
{
    "list_id": "new_list_id"
}
```

---

## 💡 Examples

### Example 1: Create Card from Leave Request

```php
use App\Models\LeaveRequest;
use App\Services\TrelloService;

public function createLeaveRequestCard(LeaveRequest $leaveRequest)
{
    $trello = app(TrelloService::class);
    
    $card = $trello->createCard([
        'name' => "Leave Request: {$leaveRequest->employee->full_name}",
        'description' => "Leave Type: {$leaveRequest->leaveType->name}\nDates: {$leaveRequest->start_date} to {$leaveRequest->end_date}\nReason: {$leaveRequest->reason}",
        'list_id' => config('services.trello.default_list_id'),
        'due_date' => $leaveRequest->start_date,
    ]);
    
    // Store Trello card ID in database for future updates
    $leaveRequest->update(['trello_card_id' => $card['id']]);
    
    return $card;
}
```

### Example 2: Update Card When Leave is Approved

```php
public function updateLeaveRequestCard(LeaveRequest $leaveRequest)
{
    if (!$leaveRequest->trello_card_id) {
        return;
    }
    
    $trello = app(TrelloService::class);
    
    $listId = $leaveRequest->status === 'approved' 
        ? 'approved_list_id' 
        : 'rejected_list_id';
    
    $trello->moveCard($leaveRequest->trello_card_id, $listId);
    $trello->addComment(
        $leaveRequest->trello_card_id,
        "Status updated to: {$leaveRequest->status}"
    );
}
```

### Example 3: Create Card from Bug Report

```php
public function createBugCard($title, $description, $priority = 'medium')
{
    $trello = app(TrelloService::class);
    
    $labels = [
        'high' => 'high_priority_label_id',
        'medium' => 'medium_priority_label_id',
        'low' => 'low_priority_label_id',
    ];
    
    return $trello->createCard([
        'name' => "[BUG] {$title}",
        'description' => $description,
        'list_id' => config('services.trello.default_list_id'),
        'labels' => [$labels[$priority]],
    ]);
}
```

---

## 🔄 Integration with GitHub (Optional)

You can also integrate Trello with GitHub using GitHub Actions or webhooks:

### GitHub Actions Example

Create `.github/workflows/trello-sync.yml`:

```yaml
name: Sync to Trello

on:
  issues:
    types: [opened]

jobs:
  create-trello-card:
    runs-on: ubuntu-latest
    steps:
      - name: Create Trello Card
        run: |
          curl -X POST "https://api.trello.com/1/cards" \
            -d "key=${{ secrets.TRELLO_API_KEY }}" \
            -d "token=${{ secrets.TRELLO_API_TOKEN }}" \
            -d "name=${{ github.event.issue.title }}" \
            -d "desc=${{ github.event.issue.body }}" \
            -d "idList=${{ secrets.TRELLO_LIST_ID }}"
```

---

## 🛠️ Troubleshooting

### Issue: "Invalid API Key"
- **Solution**: Make sure your `TRELLO_API_KEY` is correct in `.env`
- Verify at: https://trello.com/app-key

### Issue: "Invalid Token"
- **Solution**: Generate a new token at: https://trello.com/1/authorize
- Make sure the token has `read` and `write` permissions

### Issue: "Card not created"
- **Solution**: 
  - Check if `list_id` is correct
  - Verify the list exists in the board
  - Check Laravel logs: `storage/logs/laravel.log`

### Issue: "Permission denied"
- **Solution**: Make sure your Trello account has access to the board

---

## 📚 Additional Resources

- [Trello API Documentation](https://developer.atlassian.com/cloud/trello/guides/rest-api/api-introduction/)
- [Trello API Explorer](https://developer.atlassian.com/cloud/trello/rest/api-group-actions/)
- [Trello Webhooks](https://developer.atlassian.com/cloud/trello/guides/rest-api/webhooks/)

---

## 🔐 Security Notes

- **Never commit** your `.env` file with Trello credentials
- Use environment variables for all sensitive data
- Rotate your API token periodically
- Use read-only tokens when possible for read operations

---

**Last Updated**: December 2025  
**Service**: `App\Services\TrelloService`  
**Controller**: `App\Http\Controllers\TrelloController`

