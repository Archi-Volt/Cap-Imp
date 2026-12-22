#!/bin/bash

# Cap-Imp - GitHub Repository Setup Script
#
# This script helps configure the GitHub repository with:
#   - Branch protection for main
#   - Required labels (good first issue, bug, feature, documentation)
#   - Required status checks
#
# Usage: ./scripts/setup-github.sh [GITHUB_TOKEN]
#
# Requirements:
#   - GitHub CLI (gh) installed and authenticated
#   - OR GITHUB_TOKEN environment variable set
#   - Repository admin permissions
#

set -e

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Logging functions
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

# Check if GitHub CLI is installed
if ! command -v gh &> /dev/null; then
    error "GitHub CLI (gh) is not installed."
    error "Please install it from: https://cli.github.com/"
    exit 1
fi

# Check authentication
if ! gh auth status &> /dev/null; then
    error "Not authenticated with GitHub CLI."
    error "Please run: gh auth login"
    exit 1
fi

REPO=$(gh repo view --json nameWithOwner --jq '.nameWithOwner' 2>/dev/null || echo "Archi-Volt/cap-imp")

log "Configuring repository: $REPO"

echo ""
warning "This script will configure the following:"
warning "  1. Branch protection for 'main'"
warning "  2. Labels: good first issue, bug, feature, documentation"
warning "  3. Required status checks for PRs"

echo ""
read -p "Continue with configuration? [y/N]: " -n 1 -r
if [[ ! $REPLY =~ ^[Yy]$ ]]; then
    echo ""
    warning "Configuration cancelled."
    exit 0
fi

echo ""

# ============================================
# 1. Create Labels
# ============================================
log "Creating labels..."

# Good First Issue (Green)
if gh label list --repo $REPO | grep -q "good first issue"; then
    warning "Label 'good first issue' already exists"
else
    gh label create "good first issue" --color "#28a745" --description "Good for newcomers" --repo $REPO
    success "Created label: good first issue"
fi

# Bug (Red)
if gh label list --repo $REPO | grep -q "bug"; then
    warning "Label 'bug' already exists"
else
    gh label create "bug" --color "#d73a4a" --description "Something isn't working" --repo $REPO
    success "Created label: bug"
fi

# Feature (Blue)
if gh label list --repo $REPO | grep -q "feature"; then
    warning "Label 'feature' already exists"
else
    gh label create "feature" --color "#005cc5" --description "New functionality" --repo $REPO
    success "Created label: feature"
fi

# Documentation (Purple)
if gh label list --repo $REPO | grep -q "documentation"; then
    warning "Label 'documentation' already exists"
else
    gh label create "documentation" --color "#6f42c1" --description "Documentation improvements" --repo $REPO
    success "Created label: documentation"
fi

# Security (Orange)
if gh label list --repo $REPO | grep -q "security"; then
    warning "Label 'security' already exists"
else
    gh label create "security" --color "#e36414" --description "Security-related issue" --repo $REPO
    success "Created label: security"
fi

# Enhancement (Light Blue)
if gh label list --repo $REPO | grep -q "enhancement"; then
    warning "Label 'enhancement' already exists"
else
    gh label create "enhancement" --color "#006b75" --description "Feature enhancement" --repo $REPO
    success "Created label: enhancement"
fi

echo ""

# ============================================
# 2. Configure Branch Protection
# ============================================
log "Configuring branch protection for 'main'..."

# Check if branch protection already exists
PROTECTION_ID=$(gh api repos/$REPO/branches/main/protection --jq '.id' 2>/dev/null || echo "")

if [ -n "$PROTECTION_ID" ]; then
    warning "Branch protection already exists for 'main'"
else
    # Create branch protection
    gh api \
        --method PUT \
        -H "Accept: application/vnd.github+json" \
        -H "X-GitHub-Api-Version: 2022-11-28" \
        repos/$REPO/branches/main/protection \
        -f '{
            "required_status_checks": {
                "strict": true,
                "contexts": []
            },
            "enforce_admins": false,
            "required_pull_request_reviews": {
                "dismiss_stale_reviews": false,
                "require_code_owner_reviews": false,
                "required_approving_review_count": 2
            },
            "restrictions": null,
            "required_linear_history": false,
            "allow_force_pushes": false,
            "allow_deletions": false
        }'
    
    success "Branch protection configured for 'main'"
    success "  - Requires 2 pull request reviews"
    success "  - Requires status checks to pass"
    success "  - Blocks force pushes and deletions"
fi

echo ""

# ============================================
# 3. Enable Required Status Checks
# ============================================
log "Configuring required status checks..."

# Get the branch protection ID
PROTECTION_ID=$(gh api repos/$REPO/branches/main/protection --jq '.id' 2>/dev/null)

if [ -n "$PROTECTION_ID" ]; then
    # Update to require all status checks
    gh api \
        --method PATCH \
        -H "Accept: application/vnd.github+json" \
        -H "X-GitHub-Api-Version: 2022-11-28" \
        repos/$REPO/branches/main/protection \
        -f '{
            "required_status_checks": {
                "strict": true,
                "contexts": ["tests"]
            }
        }'
    
    success "Required status checks configured"
else
    warning "Could not configure status checks (branch protection may not exist)"
fi

echo ""

# ============================================
# 4. Enable GitHub Features
# ============================================
log "Enabling GitHub features..."

# Enable issues (should already be enabled)
gh api \
    --method PATCH \
    -H "Accept: application/vnd.github+json" \
    -H "X-GitHub-Api-Version: 2022-11-28" \
    repos/$REPO \
    -f '{"has_issues": true}' || warning "Could not enable issues"

# Enable discussions
gh api \
    --method PATCH \
    -H "Accept: application/vnd.github+json" \
    -H "X-GitHub-Api-Version: 2022-11-28" \
    repos/$REPO \
    -f '{"has_discussions": true}' || warning "Could not enable discussions"

# Enable security features
gh api \
    --method PATCH \
    -H "Accept: application/vnd.github+json" \
    -H "X-GitHub-Api-Version: 2022-11-28" \
    repos/$REPO \
    -f '{"security_and_analysis": {"advanced_security": {"status": "enabled"}}}' || warning "Could not enable security features"

success "GitHub features enabled"

echo ""
log "✅ All configurations completed!"
echo ""
warning "Note: Some features may require GitHub Pro/Team plan"
warning "Please verify the configuration at: https://github.com/$REPO/settings"
