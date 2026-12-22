# 📋 Symfony 7.2 + Asset Mapper - Résolution des problèmes

## 🔴 Problème : Images et Bootstrap ne s'affichent pas en local
**Cause :** Asset Mapper ne compile pas automatiquement les assets en mode dev.
**Solution :**
```bash
symfony serve  # CLI Symfony gère tout automatiquement
```

## 🔴 Problème : `server:run` introuvable
**Cause :** Depuis Symfony 7.x, la commande est dans `symfony/web-server-bundle` ou utilise le CLI Symfony.
**Solution :**
```bash
# Option 1 (recommandée)
symfony serve

# Option 2 (si CLI non installé)
composer require symfony/web-server-bundle --dev
php bin/console server:run
```

## 🔴 Problème : `/assets/...` → 404 en local
**Cause :** Asset Mapper nécessite une compilation ou un serveur adapté.
**Solution :**
```bash
# Option 1 : Compiler manuellement
php bin/console asset-map:compile

# Option 2 : Utiliser le CLI Symfony (gère automatiquement)
symfony serve
```

## ✅ Configuration recommandée
- **En dev** : `symfony serve` (gère tout automatiquement)
- **En prod** : Clever Cloud exécute `asset-map:compile` automatiquement

## 📌 Bonnes pratiques
- Toujours vider le cache après les modifications : `php bin/console cache:clear`
- Utiliser `symfony serve` pour un environnement de dev optimal
- Les assets sont servis depuis `assets/` en dev avec le CLI Symfony

## 🤖 Règles pour l'agent
- Ne fais jamais de git sans demande explicite
- Même si je te demande, demande-moi confirmation
- Lorsque je te pose une question, propose-moi d'abord le plan d'action pour que je le valide