# PowerShell script to help create GitHub repo and push code
# This script will guide you through the process

Write-Host "========================================" -ForegroundColor Cyan
Write-Host "GitHub Repository Setup Helper" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""

# Check if repo already exists
Write-Host "Current remote configuration:" -ForegroundColor Yellow
git remote -v
Write-Host ""

$repoExists = Read-Host "Does the repository 'Dara_Gov_HR_core' already exist on GitHub? (y/n)"

if ($repoExists -eq "n" -or $repoExists -eq "N") {
    Write-Host ""
    Write-Host "Please follow these steps:" -ForegroundColor Green
    Write-Host "1. Go to: https://github.com/new" -ForegroundColor White
    Write-Host "2. Repository name: Dara_Gov_HR_core" -ForegroundColor White
    Write-Host "3. Description: HR Management System for Daraa, Syria Government" -ForegroundColor White
    Write-Host "4. Select: Private" -ForegroundColor White
    Write-Host "5. DO NOT initialize with README, .gitignore, or license" -ForegroundColor Yellow
    Write-Host "6. Click 'Create repository'" -ForegroundColor White
    Write-Host ""
    Read-Host "Press Enter after you've created the repository"
}

Write-Host ""
Write-Host "========================================" -ForegroundColor Cyan
Write-Host "Authentication Setup" -ForegroundColor Cyan
Write-Host "========================================" -ForegroundColor Cyan
Write-Host ""
Write-Host "You need a Personal Access Token (PAT) to push." -ForegroundColor Yellow
Write-Host ""
Write-Host "Create one here: https://github.com/settings/tokens" -ForegroundColor White
Write-Host "1. Click 'Generate new token' -> 'Generate new token (classic)'" -ForegroundColor White
Write-Host "2. Name: Dara_Gov_HR_core" -ForegroundColor White
Write-Host "3. Select scope: 'repo' (full control)" -ForegroundColor White
Write-Host "4. Click 'Generate token'" -ForegroundColor White
Write-Host "5. COPY THE TOKEN (you won't see it again!)" -ForegroundColor Red
Write-Host ""

$token = Read-Host "Paste your Personal Access Token here"

if ($token) {
    Write-Host ""
    Write-Host "Setting up authentication..." -ForegroundColor Green
    
    # Update remote URL with token embedded (temporary, will be removed after push)
    $remoteUrl = git remote get-url origin
    $remoteUrl = $remoteUrl -replace "https://", "https://$token@"
    git remote set-url origin $remoteUrl
    
    Write-Host "Remote URL updated with token" -ForegroundColor Green
    Write-Host ""
    
    # Rename branch to main if needed
    $currentBranch = git branch --show-current
    if ($currentBranch -eq "master") {
        Write-Host "Renaming branch from 'master' to 'main'..." -ForegroundColor Yellow
        git branch -M main
    }
    
    Write-Host ""
    Write-Host "Pushing to GitHub..." -ForegroundColor Green
    git push -u origin main
    
    if ($LASTEXITCODE -eq 0) {
        Write-Host ""
        Write-Host "========================================" -ForegroundColor Green
        Write-Host "SUCCESS! Code pushed to GitHub!" -ForegroundColor Green
        Write-Host "========================================" -ForegroundColor Green
        Write-Host ""
        Write-Host "Removing token from remote URL for security..." -ForegroundColor Yellow
        git remote set-url origin https://github.com/mohamedmasalma/Dara_Gov_HR_core.git
        Write-Host "Done! Your code is now on GitHub." -ForegroundColor Green
    } else {
        Write-Host ""
        Write-Host "Push failed. Please check the error above." -ForegroundColor Red
        Write-Host "Removing token from remote URL..." -ForegroundColor Yellow
        git remote set-url origin https://github.com/mohamedmasalma/Dara_Gov_HR_core.git
    }
} else {
    Write-Host "No token provided. Exiting." -ForegroundColor Red
}

