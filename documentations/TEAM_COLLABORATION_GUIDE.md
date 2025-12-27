# Team Collaboration Guide

## 🎯 Overview
This guide explains how to add team members and set up a collaborative workflow with branch protection and pull requests.

---

## 📋 Step 1: Add Team Members as Collaborators

### For Repository Owner (You):

1. **Go to your repository:**
   - Visit: https://github.com/mohamedmasalma/Dara_Gov_HR_core
   - Click on **"Settings"** tab (top right)

2. **Navigate to Collaborators:**
   - In the left sidebar, click **"Collaborators and teams"**
   - Click **"Add people"** button

3. **Add team members:**
   - Enter their GitHub username or email address
   - Select their permission level:
     - **Read**: Can view and clone the repository
     - **Triage**: Can manage issues and pull requests
     - **Write**: Can push to the repository (recommended for developers)
     - **Maintain**: Can manage repository settings (use carefully)
     - **Admin**: Full access (only for trusted team leads)

4. **Send invitation:**
   - Click **"Add [username] to this repository"**
   - They will receive an email invitation

### Permission Levels Explained:

- **Write** (Recommended for developers):
  - Can create branches
  - Can push code
  - Can create pull requests
  - Cannot delete branches or change settings

- **Maintain** (For team leads):
  - All Write permissions
  - Can manage issues and pull requests
  - Can manage repository settings (except dangerous ones)

---

## 🔒 Step 2: Set Up Branch Protection Rules

### Protect the `main` Branch:

1. **Go to Branch Protection:**
   - Repository → **Settings** → **Branches** (left sidebar)
   - Under "Branch protection rules", click **"Add rule"**

2. **Configure Protection:**
   - **Branch name pattern**: `main`
   - **Enable these options:**
     - ✅ **Require a pull request before merging**
       - ✅ Require approvals: `1` (or more)
       - ✅ Dismiss stale pull request approvals when new commits are pushed
     - ✅ **Require status checks to pass before merging** (optional, if you have CI/CD)
     - ✅ **Require conversation resolution before merging**
     - ✅ **Require linear history** (keeps history clean)
     - ✅ **Include administrators** (even you need to follow rules)
     - ✅ **Do not allow bypassing the above settings**

3. **Save the rule:**
   - Click **"Create"** at the bottom

### What This Does:
- Prevents direct pushes to `main`
- Requires pull requests for all changes
- Requires code review before merging
- Keeps the main branch stable

---

## 🌿 Step 3: Team Workflow (For Team Members)

### Standard Git Workflow:

1. **Clone the repository:**
   ```bash
   git clone https://github.com/mohamedmasalma/Dara_Gov_HR_core.git
   cd Dara_Gov_HR_core
   ```

2. **Create a new branch for your feature:**
   ```bash
   git checkout -b feature/your-feature-name
   # Example: git checkout -b feature/add-leave-balance-calculation
   ```

3. **Make your changes:**
   - Edit files
   - Test your changes
   - Commit frequently:
     ```bash
     git add .
     git commit -m "Description of your changes"
     ```

4. **Push your branch:**
   ```bash
   git push -u origin feature/your-feature-name
   ```

5. **Create a Pull Request:**
   - Go to: https://github.com/mohamedmasalma/Dara_Gov_HR_core
   - Click **"Pull requests"** tab
   - Click **"New pull request"**
   - Select your branch (`feature/your-feature-name`) → `main`
   - Fill in:
     - **Title**: Brief description
     - **Description**: Detailed explanation of changes
     - **Reviewers**: Tag team members for review
   - Click **"Create pull request"**

6. **After Review:**
   - Address any feedback
   - Push additional commits if needed
   - Once approved, the PR can be merged

---

## 📝 Branch Naming Conventions

Use descriptive branch names:

- **Features**: `feature/add-attendance-tracking`
- **Bug fixes**: `fix/resolve-negative-minutes-calculation`
- **Hotfixes**: `hotfix/critical-security-patch`
- **Documentation**: `docs/update-api-documentation`
- **Refactoring**: `refactor/optimize-attendance-resolver`

---

## 🔄 Pull Request Template (Optional)

Create `.github/pull_request_template.md`:

```markdown
## Description
Brief description of changes

## Type of Change
- [ ] Bug fix
- [ ] New feature
- [ ] Breaking change
- [ ] Documentation update

## Testing
- [ ] Tests pass locally
- [ ] Manual testing completed

## Checklist
- [ ] Code follows project style guidelines
- [ ] Self-review completed
- [ ] Comments added for complex code
- [ ] Documentation updated
```

---

## 👥 Managing Team Access

### View Current Collaborators:
- Repository → **Settings** → **Collaborators and teams**

### Remove Access:
- Click the **"X"** next to a collaborator
- Or change their permission level

### Add Teams (if using GitHub Organizations):
- Create teams in your organization
- Add teams to the repository with appropriate permissions

---

## 🛡️ Additional Security Settings

### Enable Required Reviews:
- Settings → Branches → Edit rule
- Set minimum number of approvals (recommended: 1-2)

### Enable Status Checks:
- If you set up CI/CD (GitHub Actions, etc.)
- Require checks to pass before merging

### Restrict Push Access:
- Only allow specific people to push directly to `main`
- Everyone else must use pull requests

---

## 📚 Quick Reference for Team Members

### First Time Setup:
```bash
# Clone repository
git clone https://github.com/mohamedmasalma/Dara_Gov_HR_core.git
cd Dara_Gov_HR_core

# Configure git (if not already done)
git config user.name "Your Name"
git config user.email "your.email@example.com"

# Create your feature branch
git checkout -b feature/your-feature-name
```

### Daily Workflow:
```bash
# Update your local main branch
git checkout main
git pull origin main

# Create new branch
git checkout -b feature/new-feature

# Make changes, then:
git add .
git commit -m "Your commit message"
git push -u origin feature/new-feature

# Create PR on GitHub website
```

### Update Your Branch:
```bash
# If main has new changes, update your branch:
git checkout feature/your-feature-name
git pull origin main  # or: git merge main
git push
```

---

## 🚨 Common Issues & Solutions

### Issue: "Permission denied"
- **Solution**: Make sure you've accepted the collaborator invitation

### Issue: "Cannot push to main"
- **Solution**: This is intentional! Create a branch and use pull requests

### Issue: "Branch is behind main"
- **Solution**: Update your branch: `git pull origin main` then merge/rebase

---

## 📞 Need Help?

- GitHub Docs: https://docs.github.com/en/get-started
- Git Basics: https://git-scm.com/doc
- Contact repository admin for access issues

---

**Repository**: https://github.com/mohamedmasalma/Dara_Gov_HR_core
**Owner**: mohamedmasalma

