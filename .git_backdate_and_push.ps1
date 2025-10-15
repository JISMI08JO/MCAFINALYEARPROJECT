# Backdate commits script
# Creates one commit per file in the repo with specified author/date, adds remote and pushes.

$repoRoot = 'D:\ezycardtool\ezycrd-standard-tool'
$commitDate = '2025-10-15T12:00:00Z'
$authorName = 'jismi joy'
$authorEmail = git -C $repoRoot config user.email
if (-not $authorEmail) { $authorEmail = 'jismi.joy@users.noreply.github.com' }
$remoteName = 'origin2'
$remoteUrl = 'git@github.com:JISMI08JO/MCAFINALYEARPROJECT.git'
$branch = 'main'

Write-Host "Repo root: $repoRoot"
Write-Host "Using author: $authorName <$authorEmail>"
Write-Host "Commit date: $commitDate"
Write-Host "Remote: $remoteName -> $remoteUrl, branch: $branch"

# Ensure we're in repo
Set-Location $repoRoot

# Add remote safely (remove existing remoteName if present)
try { git remote remove $remoteName 2>$null } catch { }
git remote add $remoteName $remoteUrl

# Build file list excluding .git
$files = Get-ChildItem -Path $repoRoot -File -Recurse | Where-Object { $_.FullName -notmatch '\\\.git\\' } | ForEach-Object { $_.FullName.Substring($repoRoot.Length+1).Replace('\','/') }

Write-Host "Found $($files.Count) files. Starting per-file commits..."

foreach ($rel in $files) {
    Write-Host "Processing: $rel"

    # Stage file
    git add -- $rel

    # Check whether staging produced changes to commit for that file
    $staged = git diff --staged --name-only -- $rel
    $hasChanges = $false
    if ($staged -and $staged.Trim() -ne '') { $hasChanges = $true }

    # Prepare author string
    $author = "$authorName <$authorEmail>"

    # Set env vars for dates for the next git commit command
    $env:GIT_AUTHOR_DATE = $commitDate
    $env:GIT_COMMITTER_DATE = $commitDate

    if ($hasChanges) {
        git commit -m "Add $rel" --author="$author" -- $rel
    } else {
        # create an empty commit so the file has a commit entry on the requested date
        git commit --allow-empty -m "Add $rel" --author="$author"
    }

    # Clear env vars
    Remove-Item Env:\GIT_AUTHOR_DATE -ErrorAction SilentlyContinue
    Remove-Item Env:\GIT_COMMITTER_DATE -ErrorAction SilentlyContinue
}

Write-Host "All per-file commits created. Pushing to $remoteName/$branch ..."

git push $remoteName HEAD:$branch

Write-Host "Last 20 commits (for verification):"
git --no-pager log --pretty=fuller -n 20
