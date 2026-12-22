# GitHub Repository Setup Guide

This guide will help you configure your GitHub repository for Cap-Imp with all the necessary settings for a professional open-source project.

---

## 🎯 What Needs to Be Configured

1. **Branch Protection** for `main`
2. **Labels** for issues and pull requests
3. **Required Status Checks** for PRs
4. **GitHub Features** (issues, discussions, security)

---

## 🚀 Option 1: Automatic Setup (Recommended)

We provide a script that automates all the configuration:

```bash
# Make the script executable
chmod +x scripts/setup-github.sh

# Run the script
./scripts/setup-github.sh
```

**Requirements:**
- [GitHub CLI (gh)](https://cli.github.com/) installed
- Authenticated with `gh auth login`
- Admin permissions on the repository

---

## 🛠️ Option 2: Manual Setup

If you prefer to configure everything manually through the GitHub web interface, follow these steps:

### 1. Create Labels

**Path:** `Settings > Labels > New label`

| Label Name | Color | Description |
|------------|-------|-------------|
| `good first issue` | #28a745 (Green) | Good for newcomers |
| `bug` | #d73a4a (Red) | Something isn't working |
| `feature` | #005cc5 (Blue) | New functionality |
| `documentation` | #6f42c1 (Purple) | Documentation improvements |
| `security` | #e36414 (Orange) | Security-related issue |
| `enhancement` | #006b75 (Teal) | Feature enhancement |
| `help wanted` | #008672 (Cyan) | Request for community help |
| `invalid` | #6e7681 (Gray) | Invalid issue/PR |
| `duplicate` | #c9d1d9 (Light Gray) | Duplicate issue/PR |
| `wontfix` | #ffffff (White) | Won't be fixed |

### 2. Configure Branch Protection

**Path:** `Settings > Branches > Branch protection rules > Add rule`

**Rule name:** `main`

**Protection settings:**

✅ **Require a pull request before merging**
- [x] Require approvals: **2**
- [x] Dismiss stale pull request approvals when new commits are pushed
- [x] Require review from Code Owners (optional)

✅ **Require status checks to pass before merging**
- [x] Require branches to be up to date before merging
- [x] Status checks that are required: **All** (or specify: `tests`)

✅ **Include administrators**

⚠️ **Restrict who can push to matching branches**
- Leave empty or add specific users/teams

✅ **Do not allow bypassing the above settings**
- [x] Prevent force pushes
- [x] Prevent deletions

### 3. Enable Required Status Checks

When you enable "Require status checks to pass before merging" in the branch protection, GitHub will automatically require all status checks to pass. You can also specify specific checks if needed.

For Cap-Imp, the default `tests` check (from PHPUnit) will be required.

### 4. Enable GitHub Features

**Path:** `Settings > Features`

✅ **Issues**: Enable
✅ **Pull requests**: Enable
✅ **Discussions**: Enable (optional, recommended)
✅ **Wiki**: Disable (unless needed)
✅ **Projects**: Enable (optional)

**Path:** `Settings > Code security and analysis`

✅ **GitHub Advanced Security**: Enable (if available on your plan)
✅ **Code scanning**: Enable
✅ **Secret scanning**: Enable
✅ **Dependency graph**: Enable
✅ **Security advisories**: Enable

---

## 📋 Verification Checklist

After setup, verify the following:

- [ ] Branch `main` is protected
- [ ] At least 2 PR approvals are required
- [ ] Status checks must pass before merging
- [ ] Force pushes to `main` are blocked
- [ ] Branch deletions are blocked
- [ ] All required labels exist
- [ ] Issues feature is enabled
- [ ] Security alerts are enabled

---

## 🔄 Synchronization Script

The synchronization script (`scripts/sync-from-public.sh`) is already configured to:

1. Fetch updates from the public repository
2. Merge into the `upstream` branch of the private repository
3. Require manual confirmation before merging
4. Push changes to the private repository

**Usage:**
```bash
./scripts/sync-from-public.sh
```

**Schedule:** Every Friday at 14:00 (as per your requirements)

---

## 📊 Release Workflow

The release workflow (`.github/workflows/release.yml`) is configured to:

1. **Trigger**: On new tags matching `v*` (e.g., `v0.1.0`, `v1.0.0`)
2. **Generate**: Automatic changelog from commits
3. **Create**: GitHub Release with changelog
4. **Update**: CHANGELOG.md file
5. **Commit**: Changes to CHANGELOG.md

**To create a release:**
```bash
# Create a new tag
git tag v0.1.0

# Push the tag
git push origin v0.1.0
```

GitHub Actions will automatically:
- Generate the changelog
- Create the release
- Update CHANGELOG.md

---

## 🎉 Next Steps

1. ✅ Run the setup script or follow manual instructions above
2. ✅ Verify all configurations
3. ✅ Test the synchronization script
4. ✅ Test the release workflow with a test tag (e.g., `v0.0.0-test`)

---

## 🆘 Troubleshooting

### GitHub CLI Authentication

If `gh auth status` returns an error:
```bash
# Authenticate with GitHub CLI
gh auth login

# Or use a personal access token
export GITHUB_TOKEN=your_token_here
```

### Permission Issues

If you get permission errors:
- Make sure you have **Admin** permissions on the repository
- Check if you're authenticated with the correct account
- Verify your GitHub token has the required permissions

### Branch Protection Already Exists

If you get an error that branch protection already exists:
```bash
# List existing protection rules
gh api repos/OWNER/REPO/branches/main/protection

# Update existing rule
gh api --method PUT repos/OWNER/REPO/branches/main/protection -f '{"required_pull_request_reviews": {"required_approving_review_count": 2}}'
```

---

## 📚 Additional Resources

- [GitHub Documentation - Branch Protection](https://docs.github.com/en/repositories/configuring-branches-and-merges-in-your-repository/managing-protected-branches/about-protected-branches)
- [GitHub Documentation - Labels](https://docs.github.com/en/communities/using-templates-to-encourage-useful-issues-and-pull-requests/configuring-issue-templates-for-your-repository)
- [GitHub CLI Documentation](https://cli.github.com/)

---

**Last updated:** 2026
**Maintainer:** Cap-Imp Development Team
