# Trello Integration - Quick Setup

## 🚀 5-Minute Setup

### Step 1: Get Your Trello API Key (1 minute)

1. Go to: **https://trello.com/app-key**
2. Copy your **API Key** (looks like: `a1b2c3d4e5f6g7h8i9j0`)

### Step 2: Generate API Token (2 minutes)

1. Replace `YOUR_API_KEY` in this URL with your API key:
   ```
   https://trello.com/1/authorize?expiration=never&scope=read,write&response_type=token&name=HR%20Management%20System&key=YOUR_API_KEY
   ```

2. Open the URL in your browser
3. Click **"Allow"**
4. Copy the **Token** (long string of characters)

### Step 3: Add to .env File (1 minute)

Add these lines to your `.env` file:

```env
TRELLO_API_KEY=your_api_key_here
TRELLO_API_TOKEN=your_token_here
TRELLO_BOARD_ID=
TRELLO_DEFAULT_LIST_ID=
```

### Step 4: Get Board and List IDs (1 minute)

**Method 1: Using Artisan Command**

```bash
php artisan trello:sync
```

Then visit: `http://localhost:8000/api/trello/boards` (you'll need to add auth or use the service directly)

**Method 2: From Trello URL**

1. Open your Trello board
2. Look at the URL: `https://trello.com/b/BOARD_ID/board-name`
3. Copy the `BOARD_ID` part
4. For List ID, you'll need to:
   - Use the API endpoint: `GET /api/trello/lists?board_id=YOUR_BOARD_ID`
   - Or inspect the Trello page (Developer Tools → Network tab)

**Method 3: Quick API Test**

```bash
# Replace YOUR_KEY and YOUR_TOKEN
curl "http://localhost:8000/api/trello/boards"
```

### Step 5: Test It! (1 minute)

```bash
# Create a test card
php artisan trello:sync \
    --board=YOUR_BOARD_ID \
    --list=YOUR_LIST_ID \
    --name="Test Card" \
    --desc="Testing Trello integration"
```

Or use the API:

```bash
curl -X POST "http://localhost:8000/api/trello/cards" \
  -H "Content-Type: application/json" \
  -d '{
    "name": "Test Card",
    "description": "Testing integration",
    "list_id": "YOUR_LIST_ID"
  }'
```

---

## ✅ You're Done!

Now you can:
- Create cards from your Laravel application
- Sync issues/tasks to Trello
- Automate project management workflows

See `TRELLO_INTEGRATION_GUIDE.md` for detailed usage examples.

---

## 🔍 Need Help?

- Check `storage/logs/laravel.log` for errors
- Verify your API key and token are correct
- Make sure your board/list IDs are valid
- See the full guide: `documentations/TRELLO_INTEGRATION_GUIDE.md`
- see you 

