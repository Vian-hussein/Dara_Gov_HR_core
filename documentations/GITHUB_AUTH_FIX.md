# Fix GitHub Authentication Issue

## Problem
GitHub no longer accepts passwords for Git operations. You need to use a **Personal Access Token (PAT)**.

## Solution Options

### Option 1: Use Personal Access Token (Recommended)

1. **Create a Personal Access Token:**
   - Go to: https://github.com/settings/tokens
   - Click **"Generate new token"** → **"Generate new token (classic)"**
   - Name it: `Dara_Gov_HR_core`
   - Expiration: Choose your preference (90 days, 1 year, or no expiration)
   - Select scopes: Check **"repo"** (this gives full control of private repositories)
   - Click **"Generate token"**
   - **COPY THE TOKEN IMMEDIATELY** (you won't see it again!)

2. **Use the token when pushing:**
   - When Git prompts for username: Enter your GitHub username (`mohamedmasalma`)
   - When Git prompts for password: **Paste your Personal Access Token** (not your GitHub password)

### Option 2: Update Remote URL with Token (One-time setup)

You can embed the token in the remote URL (less secure but convenient):

```bash
# Replace YOUR_TOKEN with your actual token
git remote set-url origin https://YOUR_TOKEN@github.com/mohamedmasalma/Dara_Gov_HR_core.git
```

Then push:
```bash
git push -u origin main
```

### Option 3: Use SSH (Most Secure - Recommended for long-term)

1. **Check if you have SSH keys:**
   ```bash
   ls ~/.ssh
   ```

2. **If no SSH keys, generate one:**
   ```bash
   ssh-keygen -t ed25519 -C "mhmdmsal4@gmail.com"
   ```
   - Press Enter to accept default location
   - Optionally set a passphrase

3. **Copy your public key:**
   ```bash
   cat ~/.ssh/id_ed25519.pub
   ```
   Copy the entire output

4. **Add SSH key to GitHub:**
   - Go to: https://github.com/settings/keys
   - Click **"New SSH key"**
   - Title: `Windows PC - Dara Gov HR`
   - Paste your public key
   - Click **"Add SSH key"**

5. **Change remote to SSH:**
   ```bash
   git remote set-url origin git@github.com:mohamedmasalma/Dara_Gov_HR_core.git
   ```

6. **Push:**
   ```bash
   git push -u origin main
   ```

## Quick Fix (Right Now)

**Easiest way:** Use Option 1 - Create a PAT and use it when prompted for password.

After setting up, try pushing again:
```bash
git push -u origin main
```

When prompted:
- **Username:** `mohamedmasalma`
- **Password:** Paste your Personal Access Token

---

**Note:** Git Credential Manager has been configured to help store your credentials securely.

