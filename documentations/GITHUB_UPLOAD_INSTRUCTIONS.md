# GitHub Upload Instructions

## Step 1: Create a Private Repository on GitHub

1. Go to [GitHub.com](https://github.com) and sign in with your account (mhmdmsal4@gmail.com)
2. Click the **"+"** icon in the top right corner and select **"New repository"**
3. Fill in the repository details:
   - **Repository name**: `db_demo_gov` (or any name you prefer)
   - **Description**: "HR Management System for Daraa, Syria Government"
   - **Visibility**: Select **"Private"** ⚠️
   - **DO NOT** initialize with README, .gitignore, or license (we already have these)
4. Click **"Create repository"**

## Step 2: Connect Your Local Repository to GitHub

After creating the repository, GitHub will show you commands. Use these commands in your terminal:

```bash
# Add the remote repository (replace YOUR_USERNAME with your GitHub username)
git remote add origin https://github.com/YOUR_USERNAME/db_demo_gov.git

# Rename the branch to main (if needed)
git branch -M main

# Push your code to GitHub
git push -u origin main
```

## Alternative: Using SSH (if you have SSH keys set up)

If you prefer SSH:

```bash
git remote add origin git@github.com:YOUR_USERNAME/db_demo_gov.git
git branch -M main
git push -u origin main
```

## Step 3: Authentication

When you push, GitHub will prompt for authentication:
- **Username**: Your GitHub username
- **Password**: Use a **Personal Access Token** (not your GitHub password)

### To create a Personal Access Token:
1. Go to GitHub → Settings → Developer settings → Personal access tokens → Tokens (classic)
2. Click "Generate new token (classic)"
3. Give it a name (e.g., "db_demo_gov")
4. Select scopes: Check **"repo"** (full control of private repositories)
5. Click "Generate token"
6. **Copy the token immediately** (you won't see it again)
7. Use this token as your password when pushing

## Verification

After pushing, refresh your GitHub repository page. You should see all your files uploaded.

## Future Updates

To push future changes:

```bash
git add .
git commit -m "Your commit message"
git push
```

---

**Note**: Your git email is configured as: `mhmdmsal4@gmail.com`
**Current branch**: `master` (will be renamed to `main` when you push)

