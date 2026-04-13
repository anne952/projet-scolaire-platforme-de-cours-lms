# Installation et Configuration du Projet Laravel

## 📦 Prérequis Système

Avant de commencer, assurez-vous d'avoir installés:
- **PHP 8.1** ou supérieur
- **Composer** (PHP Dependency Manager)
- **Node.js** (optionnel, pour les assets frontend)
- **SQLite**, **MySQL** ou **PostgreSQL** (selon votre choix)

## ⚙️ Étapes d'Installation

### 1. Installer les dépendances PHP
```bash
composer install
```

### 2. Générer la clé d'application
```bash
php artisan key:generate
```

### 3. Préparer la base de données
Si vous utilisez SQLite (défaut), créez le fichier:
```bash
touch database/database.sqlite
```

Si vous utilisez MySQL, mettez à jour le fichier `.env`:
```bash
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=lms_db
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

### 4. Exécuter les migrations
```bash
php artisan migrate
```

### 5. Lancer le serveur de développement
```bash
php artisan serve
```

L'application sera accessible à: **http://localhost:8000**

## 🚀 Commandes Utiles

| Commande | Description |
|----------|-------------|
| `php artisan migrate` | Exécuter les migrations de base de données |
| `php artisan migrate:rollback` | Annuler la dernière migration |
| `php artisan db:seed` | Remplir la base de données avec des seeders |
| `php artisan make:model NomModel -m` | Créer un modèle avec migration |
| `php artisan make:controller NomController` | Créer un contrôleur |
| `php artisan route:list` | Afficher toutes les routes définies |
| `php artisan tinker` | Ouvrir la console interactive |
| `php artisan serve` | Lancer le serveur de développement |

## 📱 Pages Disponibles

- **Accueil**: [http://localhost:8000/](http://localhost:8000/)
- **Tableau de Bord**: [http://localhost:8000/dashboard](http://localhost:8000/dashboard)

## 🔍 Troubleshooting

### Problème: "No application key has been generated"
**Solution**: Exécutez `php artisan key:generate`

### Problème: "Class not found" ou erreurs d'autoload
**Solution**: Exécutez `composer dump-autoload`

### Problème: Permissions sur les fichiers
**Solution**: Assurez-vous que les répertoires `storage/` et `bootstrap/cache/` sont writable:
```bash
# Windows: Vérifiez les permissions du fichier/dossier
# Linux/Mac:
chmod -R 775 storage bootstrap/cache
```

## 📚 Documentation et Ressources

- [Documentation Officielle Laravel](https://laravel.com/docs)
- [Eloquent ORM](https://laravel.com/docs/eloquent)
- [Blade Templating](https://laravel.com/docs/blade)
- [Artisan Console](https://laravel.com/docs/artisan)

## 📝 Licence

Ce projet est sous licence MIT.
