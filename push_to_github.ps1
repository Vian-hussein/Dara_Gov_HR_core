# Simple script to push to GitHub with token
Write-Host "Pushing to GitHub..." -ForegroundColor Green
Write-Host ""
Write-Host "When prompted:" -ForegroundColor Yellow
Write-Host "  Username: mohamedmasalma" -ForegroundColor White
Write-Host "  Password: Paste your Personal Access Token" -ForegroundColor White
Write-Host ""

git push -u origin main

if ($LASTEXITCODE -eq 0) {
    Write-Host ""
    Write-Host "========================================" -ForegroundColor Green
    Write-Host "SUCCESS! Code pushed to GitHub!" -ForegroundColor Green
    Write-Host "========================================" -ForegroundColor Green
    Write-Host ""
    Write-Host "View your repository at:" -ForegroundColor Cyan
    Write-Host "https://github.com/mohamedmasalma/Dara_Gov_HR_core" -ForegroundColor Cyan
} else {
    Write-Host ""
    Write-Host "Push failed. Please check the error above." -ForegroundColor Red
}

