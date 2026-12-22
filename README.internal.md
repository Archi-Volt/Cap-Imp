# Cap-Imp - Internal Development Guide

> ⚠️ **INTERNAL ONLY** - Do not include in public repository

This document contains internal development information for the Cap-Imp team. It should be removed from any public/open-source distribution.

---

## 🏗️ Infrastructure & Deployment

### Clever Cloud Deployment

The project is configured for **Clever Cloud** deployment.

```bash
# Deploy to production
clever deploy

# Deploy to staging (if configured)
clever deploy --alias staging

# View logs
clever logs

# SSH access
clever ssh
```

**Configuration files:**
- `.clever.json` - Clever Cloud configuration
- `clevercloud/` - Deployment scripts and configuration

### Local Development with Docker

```bash
# Start all services (Postgres, etc.)
docker compose up -d

# Stop services
docker compose down

# Run commands inside container
docker compose exec php php bin/console cache:clear
```

### Database Access

**Local Development:**
```bash
# Connect to Postgres
psql -h localhost -U capimp -d capimp

# Or via Docker
docker compose exec postgres psql -U capimp -d capimp
```

**Production (Clever Cloud):**
```bash
# Use clever ssh and pgdump
clever ssh
pgdump -h $POSTGRESQL_ADDON_HOST -U $POSTGRESQL_ADDON_USER -d $POSTGRESQL_ADDON_DB > backup.sql
```

---

## 🔧 Internal Scripts & Commands

### Data Loading

The project includes a data loading script:

```bash
# Load initial fixtures
php scripts/load.php

# With Symfony console
php bin/console doctrine:fixtures:load
```

### Doctrine Migrations

```bash
# Create new migration
php bin/console make:migration

# Migrate database
php bin/console doctrine:migrations:migrate

# Sync metadata (used in post-install)
php bin/console doctrine:migrations:sync-metadata-storage
```

### Cache Management

```bash
# Clear cache
php bin/console cache:clear

# Warm up cache
php bin/console cache:warmup
```

---

## 👥 Team Workflow

### Branch Strategy

| Branch Type | Naming Convention | Purpose |
|-------------|-------------------|---------|
| Feature | `feature/USTF100-description` | New features |
| Bugfix | `fix/description` | Bug fixes |
| Hotfix | `hotfix/description` | Urgent production fixes |
| Release | `release/v1.x.x` | Release preparation |
| Main | `main` | Production-ready code |

**Current branch:** `USTF100` (from git context)

### Git Workflow

```bash
# Create feature branch
git checkout -b feature/USTF100-new-feature

# Regular commits
git commit -m "USTF100: Add new functionality"

# Push and create PR
git push origin feature/USTF100-new-feature
# Then create PR on GitHub/GitLab
```

### Code Review Process

- ✅ Minimum **2 approvals** required for merges to `main`
- ✅ All tests must pass (`vendor/bin/phpunit`)
- ✅ Code must follow project standards
- ✅ PR description must include:
  - What was changed
  - Why it was changed
  - Screenshots (if UI changes)
  - Linked issues

---

## 📊 Project Structure

```
Cap-Imp/
├── config/              # Symfony configuration
│   ├── packages/        # Bundle configurations
│   └── routes/          # Custom routes
├── migrations/          # Doctrine migrations
│   └── Version2026*.php # Versioned migrations
├── public/              # Web root
│   └── index.php        # Front controller
├── scripts/             # Internal scripts
│   └── load.php         # Data loading script
├── src/                 # Application source
│   ├── Controller/      # Controllers
│   ├── Entity/          # Doctrine entities
│   ├── Repository/      # Data repositories
│   ├── Service/         # Business services
│   └── ...
├── tests/               # PHPUnit tests
├── assets/              # Frontend assets
│   ├── controllers/     # Stimulus controllers
│   └── *.js             # JavaScript files
└── templates/           # Twig templates
```

---

## 🔐 Security & Access

### Admin Access

- Admin dashboard: `/admin`
- Security controller routes: `/login`, `/logout`

### Authentication

The project uses Symfony's security system with:
- User entity: `App\Entity\User`
- User repository: `App\Repository\UserRepository`
- Authentication via `SecurityController`

### Environment Variables

**Required variables** (in `.env`):
```bash
APP_ENV=prod
APP_SECRET=...         # Generate with: php bin/console secrets:generate-keys
DATABASE_URL=...        # Postgres connection
```

---

## 📞 Internal Contacts

| Role | Contact | Responsibilities |
|------|---------|------------------|
| Tech Lead | - | Architecture, code reviews |
| Product Owner | - | Features, priorities |
| DevOps | - | Deployment, infrastructure |

---

## 🚨 Troubleshooting

### Common Issues

**Database connection failed:**
```bash
# Check .env file
nano .env

# Test connection
php bin/console doctrine:query:sql "SELECT 1"
```

**Migration errors:**
```bash
# Rollback last migration
php bin/console doctrine:migrations:migrate --down PREV

# Re-run migrations
php bin/console doctrine:migrations:migrate
```

**Cache issues:**
```bash
# Clear all cache
php bin/console cache:pool:clear cache.global_clearer

# Rebuild bootstrap cache
rm -rf var/bootstrap.php.cache
php bin/console cache:warmup
```

### Clever Cloud Specific

**Deployment failed:**
```bash
# Check Clever Cloud logs
clever logs --since 1h

# Check build logs
clever logs --type build
```

**Environment variables not set:**
```bash
# List all environment variables
clever env

# Set new variable
clever env set MY_VAR=value
```

---

## 📝 Notes

- This file must **NOT** be included in public repositories
- Sensitive information (passwords, API keys) should **NEVER** be committed
- Use `.env.local` for local overrides (not committed to git)
- Always update this document when internal processes change

---

**Last updated:** $(date)
**Maintainer:** Cap-Imp Development Team
