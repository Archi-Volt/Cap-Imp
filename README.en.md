# Cap-Imp

Cap-Imp is a data governance and sharing platform that connects data producers, consumers, and animators to document and provide relevant and trustworthy data products within the organization.

[![Tests](https://github.com/Archi-Volt/cap-imp/actions/workflows/tests.yml/badge.svg)](https://github.com/Archi-Volt/cap-imp/actions/workflows/tests.yml)
[![License](https://img.shields.io/badge/license-AGPL--3.0-blue)](./LICENSE)
[![Version](https://img.shields.io/badge/version-0.x-orange)](./CHANGELOG.md)

Each shared data gains reliability through the Data Owners validation circuit; each consumer saves time thanks to centralized search and documented uses; each organization gains visibility through usage metrics.

## ✨ Features

Designed around the real personas of the data company (DataOffice, Data Owner, producer, consumer, management):

- **Data product catalog**: producers publish their datasets and products, with links to the tool, documentation, and usage tutorials.
- **Multi-criteria search** for consumers: find the right data product according to domain, use, relevance.
- **Data Owners validation circuit**: each added dataset or product receives a "Create" stamp before publication, "Read" for access, ensuring quality and traceability.
- **Usage precautions and expected uses documentation**, directly supported by business referents.
- **Community engagement**: likes on products, anomaly reporting, improved productivity through user feedback.
- **Usage metrics and searches performed** to drive governance (producer/consumer segmentation, trust indices to come).

## 🗺️ Roadmap

| Version | Main Focus Areas |
| --- | --- |
| **1** (in progress) | Catalog, multi-criteria search, owner stamps, likes, usage metrics |
| **2** | Producer/consumer segmentation, tutorials, documented uses and precautions |
| **3** | Trust indices, standards and norms, community, conversational search |
| **4** | Best products, user anomaly reporting |
| **5** | Opening outside the company, test-dev code, usage dashboards, quality indices |

## 🚀 Quick Start

### Prerequisites

- PHP 8.2+ and Composer
- A Postgres database
- Docker (optional, for `docker compose up`)

### Installation

```bash
git clone https://github.com/Archi-Volt/cap-imp.git
cd cap-imp
composer install
```

<!-- TODO: Complete DevOps -->

### Run the Application

```bash
# Docker option (compose.yaml present at root)
docker compose up -d

# Or locally
php bin/console server:run
```


## 🧪 Testing

```bash
vendor/bin/phpunit
```

## 🤝 Contributing

Contributions are welcome! The workflow:

1. Fork the repo, create a branch named `feat/my-topic` or `fix/my-topic`.
2. Keep tests up to date: any PR must pass CI and cover the modification.
3. Submit a descriptive PR to `main` (protected branch).

See [CONTRIBUTING.md](./CONTRIBUTING.md) for details. Getting started is easy: look for issues labeled `good first issue`.

## 🔒 Security

Found a vulnerability? Do not open a public issue: follow the procedure described in [SECURITY.md](./SECURITY.md).

## 📄 License

This project is released under **AGPL-3.0** license: free use and modification, including commercial, provided that derivative works and services that expose it remain open as well. See [LICENSE](./LICENSE).

## 👤 About

Cap-Imp is developed and maintained by [Archi-Volt](https://github.com/Archi-Volt), data consulting firm.
