# Déclaration d'accessibilité

## Engagement

La plateforme **Cap-Imp** s’engage à rendre ses contenus accessibles, conformément à l’article 47 de la loi n° 2005-102 du 11 février 2005 pour l’égalité des droits et des chances, la participation et la citoyenneté des personnes handicapées.

Cette déclaration d’accessibilité s’applique à la plateforme **Cap-Imp** (https://cap-imp.cleverapps.io).

## État de conformité

La plateforme **Cap-Imp** est **partiellement conforme** au **Référentiel général d’amélioration de l’accessibilité (RGAA)**, version 4.1, en raison des non-conformités et des dérogations listées ci-dessous.

### Niveau de conformité
- **Audits réalisés** : Auto-évaluation via outils WAVE, axe DevTools, NVDA/VoiceOver
- **Date de l’audit** : Décembre 2025
- **Technologies utilisées** : HTML5, CSS3, JavaScript (ES6+), Symfony 7.2, Asset Mapper

## Résultats des tests

### ✅ **Conformes**
- **Balises sémantiques** : Utilisation de `<nav>`, `<main>`, `<button>`, `<header>`, `<footer>`
- **Alternatives textuelles** : Toutes les images ont un attribut `alt` descriptif
- **Contraste des couleurs** : Ratio ≥ 4,5:1 pour le texte (corrigé via `#1a365d`)
- **Icônes décoratives** : Toutes les icônes Font Awesome ont `aria-hidden="true"`
- **ARIA** : Attributs `aria-label`, `aria-current`, `aria-describedby` ajoutés sur les éléments interactifs
- **Navigation clavier** : Tous les éléments interactifs sont accessibles au clavier
- **Structure HTML** : Hiérarchie des titres respectée (`<h1>` à `<h6>`)
- **Labels de formulaires** : Tous les champs ont un `aria-label` ou un `<label>` associé

### ⚠️ **Non-conformités identifiées**

| **Critère RGAA** | **Problème** | **Impact** | **Solution envisagée** | **Échéance** |
|------------------|--------------|------------|------------------------|--------------|
| 1.1 | Images de type "Illustration" avec alt générique | Mineur | Remplacer par des libellés descriptifs contextuels | Q1 2026 |
| 8.7 | Tables de mise en page (ex: `productCreator-table`) | Mineur | Remplacer par des divs + CSS Grid | Q2 2026 |
| 13.1 | Absence de `role="presentation"` sur certaines tables | Mineur | Ajouter `role="presentation"` aux tables de mise en page | Q1 2026 |

### 📋 **Détails des corrections récentes**
- **ARIA** : Ajout de `aria-hidden="true"` sur toutes les icônes Font Awesome
- **Contraste** : Remplacement de `#5b8adc` par `#1a365d` (ratio 8,5:1 avec le blanc)
- **Labels** : Remplacement de "Option X" par des libellés descriptifs (ex: "Jeu de données")
- **Boutons** : Ajout de `loading="lazy"` sur toutes les images pour les performances

## Améliorations et plan d’action

### Court terme (Q1 2026)
- [ ] Remplacer les labels génériques "Illustration" par des descriptions contextuelles
- [ ] Ajouter `role="presentation"` aux tables de mise en page
- [ ] Tester avec les lecteurs d’écran (NVDA, VoiceOver, JAWS)

### Moyen terme (Q2 2026)
- [ ] Remplacer les tables de mise en page par des divs + CSS Grid
- [ ] Auditer avec des utilisateurs en situation de handicap
- [ ] Intégrer un outil de monitoring d’accessibilité (ex: axe-core)

### Long terme (2027)
- [ ] Atteindre le niveau **AA** du RGAA sur l’ensemble de la plateforme
- [ ] Documenter les bonnes pratiques d’accessibilité pour les développeurs
- [ ] Former l’équipe aux standards WCAG 2.2

## Méthodes de test

### Outils utilisés
- **WAVE** (WebAIM) : Vérification automatique des erreurs de base
- **axe DevTools** : Audit complet des critères WCAG
- **NVDA** (Windows) : Lecteur d’écran pour navigation et tests manuels
- **VoiceOver** (macOS/iOS) : Lecteur d’écran natif Apple
- **Contraste** : Vérification manuelle avec les outils de développement du navigateur

### Navigateurs et technologies d’assistance testés
- Chrome (dernière version) + NVDA
- Firefox (dernière version) + NVDA
- Safari (dernière version) + VoiceOver
- Mobile : iOS (VoiceOver), Android (TalkBack)

## Recours et contact

Si vous rencontrez des difficultés pour accéder à un contenu ou une fonctionnalité de la plateforme, vous pouvez nous contacter via :

- **Email** : [cap-imp@archi-volt.eu](mailto:cap-imp@archi-volt.eu)
- **Formulaire de contact** : [Formulaire en ligne](/

Nous nous engageons à vous répondre sous **48 heures** et à mettre en place une solution dans les **7 jours** suivant votre signalement.

### Voies de recours
Si vous n’êtes pas satisfait de notre réponse, vous pouvez saisir le **Défenseur des droits** :
- [https://www.defenseurdesdroits.fr](https://www.defenseurdesdroits.fr)
- **Téléphone** : 09 69 39 00 00 (appel non surtaxé)

## Technologie utilisée

- **Framework** : Symfony 7.2
- **Frontend** : HTML5, CSS3, JavaScript (ES6+), Bootstrap 5
- **Asset Management** : Symfony Asset Mapper
- **Hébergement** : Clever Cloud

---

**Dernière mise à jour** : 15 décembre 2025

*Cette déclaration est mise à jour régulièrement pour refléter l’état actuel de l’accessibilité de la plateforme.*
