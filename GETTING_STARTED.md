# Plateforme LMS - Bienvenue 👋

Votre projet Laravel est prêt pour le développement!

## 🎯 Prochaines Étapes

1. **Lire le guide d'installation**: Consultez [SETUP.md](SETUP.md) pour installer les dépendances
2. **Installer Composer**: `composer install`
3. **Préparer la base de données**: Configurer votre `.env`
4. **Exécuter les migrations**: `php artisan migrate`
5. **Lancer le serveur**: `php artisan serve`

## 📁 Structure du Projet

```
Plateforme de cours (LMS)/
├── app/                      # Code applicatif
│   ├── Http/Controllers/      # Contrôleurs
│   ├── Models/                # Modèles Eloquent
│   └── Providers/             # Service providers
├── config/                    # Fichiers de configuration
├── database/                  # Migrations et seeders
├── resources/
│   └── views/                 # Templates Blade
├── routes/                    # Définition des routes
├── storage/                   # Logs et fichiers
├── public/                    # Fichiers publics (CSS, JS, images)
├── bootstrap/                 # Bootstrap de l'application
├── tests/                     # Tests unitaires et fonctionnels
├── .env                       # Variables d'environnement (LOCAL)
├── .env.example               # Exemple de variables d'environnement
├── composer.json              # Dépendances PHP
└── README.md                  # Documentation
```

## 🚀 Commandes Essentielles

```bash
# Installation
composer install
php artisan key:generate

# Base de données
php artisan migrate
php artisan db:seed

# Développement
php artisan serve          # Lancer le serveur (http://localhost:8000)
php artisan tinker         # Console interactive

# Faire du debug
php artisan route:list     # Voir toutes les routes
php artisan config:show    # Voir la configuration
```

## 📖 Guides de Développement

- ✅ [SETUP.md](SETUP.md) - Guide d'installation complet
- 📚 [README.md](README.md) - Documentation générale
- 🔧 [.github/copilot-instructions.md](.github/copilot-instructions.md) - Conventions de code et bonnes pratiques

## 💡 Conseils pour Débuter

- **Créer un modèle**: `php artisan make:model Cours -m` (avec migration)
- **Créer un contrôleur**: `php artisan make:controller CoursController --resource`
- **Ajouter une route**: Éditez `routes/web.php`
- **Créer une vue**: Ajoutez un fichier `.blade.php` dans `resources/views/`

## 🆘 Besoin d'Aide?

Si vous avez des questions:
1. Consultez la [documentation Laravel officielle](https://laravel.com/docs)
2. Vérifiez les fichiers de condition dans `storage/logs/`
3. Utilisez `php artisan tinker` pour tester votre code

Bonne chance dans vos développements! 🎯
