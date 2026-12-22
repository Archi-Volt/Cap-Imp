# Changelog

All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](https://keepachangelog.com/en/1.0.0/),
and this project adheres to [Semantic Versioning](https://semver.org/spec/v2.0.0.html).

---

## [0.2.0] - 2027-12-22

### Added
- Initial open-source release preparation
- SPDX license identifiers added to all source files
- Complete documentation suite (CONTRIBUTING.md, CODE_OF_CONDUCT.md, SECURITY.md, README.en.md)
- GitHub workflows for automated releases
- Internal development guide (README.internal.md)
- Synchronization script for public/private repository management

### Changed
- Updated composer.json package name from `symfony/skeleton` to `cap-imp/cap-imp`
- Updated license from `proprietary` to `AGPL-3.0-or-later` in composer.json and package.json
- Updated project description to reflect Cap-Imp platform purpose
- Removed default Symfony skeleton comments from source files

---

## [0.1.0] - 2026-04-27

### Added
- **Core Platform**: Initial Cap-Imp platform structure with Symfony 7.2
- **Data Governance**: 
  - Data product catalog with publishing capabilities
  - Multi-criteria search for data consumers
  - Data Owner validation circuit (Create/Read stamps)
- **User Management**: 
  - User entity and authentication system
  - Role-based access control
  - User repository and security controllers
- **Data Products**: 
  - Product entity with metadata
  - Product repository with search capabilities
  - Product creation and management workflows
- **Tracking System**: 
  - Tracker entity for usage metrics
  - Tracker repository
  - Tracking controller and API endpoints
- **Configuration**: 
  - App configuration system
  - Tunnel configuration
  - User configuration
  - Registre configuration
- **Frontend**: 
  - Stimulus controllers (hello, csrf_protection)
  - JavaScript utilities (ajax, product_search, ia_chat, product_popup, product_tunnel)
  - Bootstrap integration
- **API**: 
  - REST endpoints for product management
  - API tracking endpoints
  - Authentication endpoints

### Changed
- Initial project setup and architecture

---

## [0.0.1] - 2025-07-31

### Added
- Project initialization with Symfony skeleton
- Basic project structure
- Initial database schema
- First functional tests

---

## 📌 Release Naming Convention

| Version | Format | Description |
|---------|--------|-------------|
| Major | `vX.0.0` | Breaking changes, new major features |
| Minor | `v0.X.0` | New backward-compatible features |
| Patch | `v0.1.X` | Backward-compatible bug fixes |

---

## 📊 Version History

| Version | Release Date | Status |
|---------|---------------|--------|
| Unreleased | - | In development |
| 0.1.0 | 2026-04-27 | Initial functional release |
| 0.0.1 | 2025-07-31 | Project initialization |

---

## 🔄 Roadmap

The following features are planned for future releases:

| Version | Planned Features |
|---------|------------------|
| **1.0** | Producer/consumer segmentation, tutorials, documented uses and precautions |
| **2.0** | Trust indices, standards and norms, community features, conversational search |
| **3.0** | Best products highlighting, user anomaly reporting |
| **4.0** | External opening, test-dev code, usage dashboards, quality indices |

---

## 📝 How to Contribute to the Changelog

1. **For maintainers**: When creating a release, update this file with all changes since the last release
2. **For contributors**: When submitting a PR, include a changelog entry in your PR description using the format:
   ```
   ### Added
   - [Feature] Description of new feature
   
   ### Changed
   - [Component] Description of change
   
   ### Fixed
   - [Issue] Description of bug fix
   ```
3. **Automated**: The release workflow will automatically update this file when a new tag is pushed

---

## 🔒 Security Notes

Security vulnerabilities are **not** listed in this changelog. For security-related changes, please see our [SECURITY.md](./SECURITY.md) file and the associated security advisories.

---

## 📄 License

This project is licensed under the AGPL-3.0-or-later license. See [LICENSE](./LICENSE) for details.

---

*Generated and maintained by the Cap-Imp Development Team*
*Last updated: $(date +%Y-%m-%d)*
