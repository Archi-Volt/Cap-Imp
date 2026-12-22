
# Cap-Imp

Cap-Imp est une plateforme de gouvernance et de partage des données qui met en relation les producteurs, les consommateurs et les animateurs des produits de données, pour documenter, et proposer des produits de données pertinents et de confiance au sein de l'organisation.


[![Tests](https://github.com/Archi-Volt/cap-imp/actions/workflows/tests.yml/badge.svg)](https://github.com/Archi-Volt/cap-imp/actions/workflows/tests.yml)
[![Licence](https://img.shields.io/badge/license-AGPL--3.0-blue)](./LICENSE)
[![Version](https://img.shields.io/badge/version-0.x-orange)](./CHANGELOG.md)

Chaque donnée partagée gagne en fiabilité grâce au circuit de validation des Data Owners ; chaque consommateur gagne du temps grâce à une recherche centralisée et à des usages documentés ; chaque organisation gagne en visibilité grâce aux métriques d'utilisation.

## ✨ Fonctionnalités

Conçu autour des personas réels de l'entreprise data (DataOffice, Data Owner, producteur, consommateur, direction) :

- **Catalogue de produits data** : les producteurs publient leurs datasets et produits, avec liens vers l'outil, documentation et tutoriels d'aide à l'utilisation.
- **Recherche multicritère** pour les consommateurs : retrouver le bon produit data selon le domaine, l'usage, la pertinence.
- **Circuit de validation des Data Owners** : chaque dataset ou produit ajouté reçoit un tampon « Create » avant publication, « Read » pour l'accès, garantissant qualité et traçabilité.
- **Documentation des précautions d'usage et des usages attendus**, portée directement par les référents métier.
- **Engagement communautaire** : likes sur les produits, signalement d'anomalies, meilleure productivité via les retours des utilisateurs.
- **Métriques d'utilisation et recherches effectuées** pour animer la gouvernance (segmentation producteur / consommateur, indices de confiance à venir).

## 🗺️ Roadmap

| Version | Axes principaux |
| --- | --- |
| **1** (en cours) | Catalogue, recherche multicritère, tampons owner, likes, métriques d'utilisation |
| **2** | Segmentation producteur / consommateur, tutoriels, usages et précautions documentés |
| **3** | Indices de confiance, standards et normes, communauté, recherche conversationnelle |
| **4** | Meilleurs produits, remontée d'anomalies utilisateurs |
| **5** | Ouverture hors entreprise, code test-dev, dashboards d'utilisation, indices qualité |

## 🚀 Démarrage rapide

### Prérequis

- PHP 8.2+ et Composer
- Une base de données Postgres
- Docker (optionnel, pour `docker compose up`)

### Installation

```bash
git clone https://github.com/Archi-Volt/cap-imp.git
cd cap-imp
composer install
```

<!-- TODO : A completer DevOps -->

### Lancer l'application

```bash
# Option Docker (compose.yaml présent à la racine)
docker compose up -d

# Ou en local
php bin/console server:run
```


## 🧪 Tests

```bash
vendor/bin/phpunit
```

## 🤝 Contribuer

Les contributions sont bienvenues ! Le workflow :

1. Fork du repo, branche nommée `feat/mon-sujet` ou `fix/mon-sujet`.
2. Tests à jour : toute PR doit passer la CI et couvrir la modification.
3. PR descriptive vers `main` (branche protégée).

Voir [CONTRIBUTING.md](./CONTRIBUTING.md) pour le détail. Les premiers pas sont facilités : cherchez les issues marquées `good first issue`.

## 🔒 Sécurité

Une vulnérabilité ? Ne pas ouvrir d'issue publique : suivre la procédure décrite dans [SECURITY.md](./SECURITY.md).

## 📄 Licence

Ce projet est publié sous licence **AGPL-3.0** : usage et modification libres, y compris commerciaux, à condition que les œuvres dérivées et les services qui l'exposent restent eux aussi ouverts. Voir [LICENSE](./LICENSE).

## 👤 À propos

Cap-Imp est développé et maintenu par [Archi-Volt](https://github.com/Archi-Volt), conseil en données.