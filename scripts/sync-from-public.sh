#!/bin/bash

# Cap-Imp - Synchronization Script from Public to Private Repository
#
# This script synchronizes the public GitHub repository with the private
# Archi-Volt repository. It should be run every Friday at 14:00.
#
# Usage: ./scripts/sync-from-public.sh
#
# Requirements:
#   - Git installed
#   - SSH access to both repositories
#   - Private repository remote named 'private' or 'origin'
#

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
PUBLIC_REPO="git@github.com:Archi-Volt/cap-imp.git"
PRIVATE_BRANCH="upstream"
SOURCE_BRANCH="main"
SYNC_BY="cap-imp@archi-volt.eu"

# Logging function
log() {
    echo -e "${BLUE}[$(date +'%Y-%m-%d %H:%M:%S')]${NC} $1"
}

success() {
    echo -e "${GREEN}✓${NC} $1"
}

error() {
    echo -e "${RED}✗${NC} $1"
}

warning() {
    echo -e "${YELLOW}⚠${NC} $1"
}

# Check if we're on the correct branch
current_branch=$(git rev-parse --abbrev-ref HEAD)
if [ "$current_branch" != "$PRIVATE_BRANCH" ]; then
    warning "You are on branch '$current_branch'. Switching to '$PRIVATE_BRANCH'..."
    git checkout $PRIVATE_BRANCH
fi

# Add or update public remote
if git remote | grep -q "^public$"; then
    log "Public remote already exists, fetching updates..."
    git fetch public
else
    log "Adding public remote repository..."
    git remote add public $PUBLIC_REPO
    git fetch public
fi

# Check for new commits on public/main
public_commits=$(git rev-list public/$SOURCE_BRANCH..HEAD --count 2>/dev/null || echo "0")
private_commits=$(git rev-list HEAD..public/$SOURCE_BRANCH --count 2>/dev/null || echo "0")

if [ "$private_commits" -eq "0" ]; then
    success "No new commits to synchronize from public repository."
    exit 0
fi

log "Found $private_commits new commits from public repository."

# Perform the merge
echo ""
warning "The following commits will be merged into $PRIVATE_BRANCH:"
git log --oneline HEAD..public/$SOURCE_BRANCH

echo ""
read -p "Continue with synchronization? [y/N]: " -n 1 -r
if [[ ! $REPLY =~ ^[Yy]$ ]]; then
    echo ""
    warning "Synchronization cancelled."
    exit 1
fi

echo ""
log "Merging public/$SOURCE_BRANCH into $PRIVATE_BRANCH..."

# Merge with no fast-forward to keep history clean
git merge --no-ff public/$SOURCE_BRANCH -m "Sync from public repository [$(date +'%Y-%m-%d %H:%M')]" --edit

# Push to private repository
log "Pushing to private repository..."
git push origin $PRIVATE_BRANCH

success "Synchronization completed successfully!"
success "$private_commits commits merged from public repository."

# Show summary
echo ""
log "Summary:"
echo "  - Source: public/$SOURCE_BRANCH"
echo "  - Target: $PRIVATE_BRANCH"
echo "  - Commits merged: $private_commits"
echo "  - Synchronized by: $SYNC_BY"
echo "  - Date: $(date +'%Y-%m-%d %H:%M:%S')"
