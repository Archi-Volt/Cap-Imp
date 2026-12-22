# Contributing to Cap-Imp

Thank you for your interest in contributing to **Cap-Imp**! We welcome contributions from everyone.

This document describes how to contribute to Cap-Imp, a data governance and sharing platform.

---

## 📧 Communication

- **Contact**: For questions about contributing, please email **cap-imp@archi-volt.eu**
- **Response time**: We aim to respond to all issues and pull requests within **1 week**

---

## 🌍 Project Structure

Cap-Imp uses a **dual-repository model**:
- **Public repository** (GitHub): For external contributions and open-source community
- **Private repository** (Archi-Volt internal): For internal development and proprietary features

### Contribution Flow

```
External Contributor → Fork (GitHub) → Pull Request → Public Repo (main)
                          ↓
                   Internal Team → Sync to Private Repo (upstream)
```

---

## 🚀 Getting Started

### Prerequisites

- PHP 8.2+
- Composer
- PostgreSQL
- Git
- GitHub account

### Setting Up Your Development Environment

1. **Fork the repository** on GitHub
2. **Clone your fork** locally:
   ```bash
   git clone https://github.com/YOUR_USERNAME/cap-imp.git
   cd cap-imp
   ```
3. **Install dependencies**:
   ```bash
   composer install
   ```
4. **Set up your database** (see README.md for configuration)

---

## 💡 How to Contribute

### Reporting Bugs

Before reporting a bug, please:
1. Check if the issue already exists in the [GitHub Issues](https://github.com/Archi-Volt/cap-imp/issues)
2. Verify you're using the latest version

When reporting a bug, please include:
- A clear description of the problem
- Steps to reproduce
- Expected vs. actual behavior
- Your PHP version
- Any relevant error messages or logs

### Suggesting Features

Feature requests should include:
- A clear description of the feature
- The business need it addresses
- Any technical considerations
- Potential impact on existing functionality

### Submitting Pull Requests

**Process:**
1. Create a feature/bugfix branch from `main`:
   ```bash
   git checkout -b feature/my-feature
   # or
   git checkout -b fix/bug-description
   ```
2. Make your changes
3. **Sign off your commits** (required):
   ```bash
   git commit -s -m "Description of changes"
   ```
   The `-s` flag adds `Signed-off-by: Your Name <your@email.com>` to attest you have the right to submit under the AGPL-3.0 license.

4. Push to your fork:
   ```bash
   git push origin feature/my-feature
   ```
5. **Open a Pull Request** to the `main` branch of the **public repository**

**Pull Request Requirements:**
- [ ] All tests pass (`vendor/bin/phpunit`)
- [ ] Documentation is updated (if applicable)
- [ ] Screenshots are provided for UI changes
- [ ] Commits are signed off (`-s`)
- [ ] PR description includes:
  - What was changed
  - Why it was changed
  - Linked issues (if any)
- [ ] Minimum 2 approvals from maintainers

---

## 🔄 Synchronization Process (Internal Use)

> **Note**: This section describes the internal synchronization process between public and private repositories.

- **Responsible**: cap-imp@archi-volt.eu
- **Schedule**: Every Friday at 14:00
- **Source**: Public repository (`main` branch)
- **Target**: Private repository (`upstream` branch)

To manually synchronize:
```bash
./scripts/sync-from-public.sh
```

---

## 📦 Releases

- **Responsible**: cap-imp@archi-volt.eu
- **Versioning**: Semantic Versioning (SemVer) - `v0.x.y` format
- **Automation**: Releases are automated via GitHub Actions

### Release Process

1. Create a release branch:
   ```bash
   git checkout -b release/v0.x.y
   ```
2. Update CHANGELOG.md with new features, fixes, and changes
3. Update version numbers if needed
4. Create and push a tag:
   ```bash
   git tag v0.x.y
   git push origin v0.x.y
   ```
5. GitHub Actions will automatically:
   - Generate release notes
   - Create a GitHub Release
   - Update changelog

---

## 📜 Code of Conduct

We expect all contributors to follow these guidelines:

- **Be respectful**: Treat everyone with kindness and respect
- **Be collaborative**: Work together to find the best solutions
- **Be constructive**: Provide helpful, actionable feedback
- **Be patient**: Remember that open source is built by volunteers

---

## 🔒 Security Vulnerabilities

If you discover a security vulnerability, **do not open a public issue**. Please see [SECURITY.md](./SECURITY.md) for the vulnerability reporting process.

---

## 📄 License

By contributing to Cap-Imp, you agree that your contributions will be licensed under the **AGPL-3.0-or-later** license. See [LICENSE](./LICENSE) for details.

---

## 🙏 Recognition

All contributions are greatly appreciated! Contributors will be recognized in the project's contributors list and release notes.

---

**Thank you for contributing to Cap-Imp!** 🎉
