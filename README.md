# Plateforme LMS (Learning Management System)

Une plateforme d'apprentissage en ligne moderne basée sur **Laravel 10**.

## 🚀 Démarrage Rapide

### Prérequis
- PHP 8.1 ou supérieur
- Composer
- Node.js (optionnel, pour les assets frontend)

### Installation

1. **Installer les dépendances PHP**
   ```bash
   composer install
   ```

2. **Générer la clé d'application**
   ```bash
   php artisan key:generate
   ```

3. **Créer la base de données**
   ```bash
   touch database/database.sqlite
   ```

4. **Exécuter les migrations**
   ```bash
   php artisan migrate
   ```

5. **Lancer le serveur de développement**
   ```bash
   php artisan serve
   ```

L'application sera accessible à `http://localhost:8000`

## 📁 Structure du Projet

```
├── app/
│   ├── Http/Controllers/    # Contrôleurs
│   └── Models/              # Modèles Eloquent
├── config/                  # Fichiers de configuration
├── database/
│   ├── migrations/          # Migrations de base de données
│   └── seeders/             # Seeders
├── resources/
│   └── views/               # Vues Blade
├── routes/
│   ├── web.php              # Routes web
│   └── api.php              # Routes API
├── storage/                 # Logs et fichiers stockés
└── public/                  # Fichiers publics
```

## 🔧 Commandes Utiles

- `php artisan migrate` - Exécuter les migrations
- `php artisan make:model NomModel -m` - Créer un modèle avec migration
- `php artisan make:controller NomController` - Créer un contrôleur
- `php artisan make:migration nom_migration` - Créer une migration
- `php artisan db:seed` - Remplir la base de données
- `php artisan serve` - Lancer le serveur

## 📖 Documentation

Pour plus d'informations, consultez la [documentation officielle de Laravel](https://laravel.com/docs)

## 📝 License

Ce projet est sous licence MIT.
