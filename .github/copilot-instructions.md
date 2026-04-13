# Instructions Copilot pour Plateforme LMS

## 📋 Guide de Développement

### Architecture du Projet

Ce projet Laravel est structuré suivant le pattern MVC (Model-View-Controller):

- **Models** (`app/Models/`) : Représentation des données et logique métier
- **Controllers** (`app/Http/Controllers/`) : Logique de requête/réponse
- **Views** (`resources/views/`) : Templates Blade pour l'interface utilisateur
- **Routes** (`routes/web.php` et `routes/api.php`) : Définition des endpoints

### Conventions de Code

1. **Nommage** : 
   - Classes et Modèles : PascalCase (e.g., `User`, `CourseController`)
   - Méthodes et propriétés : camelCase (e.g., `getUserCourses()`)
   - Migrations : snake_case avec timestamp (e.g., `2024_04_06_create_users_table`)

2. **Modèles Eloquent** :
   ```php
   // Toujours ajouter les casts et fillable
   class User extends Model {
       protected $fillable = ['name', 'email', 'password'];
       protected $casts = ['email_verified_at' => 'datetime'];
   }
   ```

3. **Contrôleurs** :
   - Ressource complète (CRUD) : Utiliser `--resource` pour le scaffolding
   - Une seule responsabilité par action
   - Retourner des réponses structurées

### Workflow Typique pour les Nouvelles Fonctionnalités

1. **Créer le Modèle** avec migration
   ```bash
   php artisan make:model NomModele -m
   ```

2. **Créer le Contrôleur** ressource
   ```bash
   php artisan make:controller NomController --resource
   ```

3. **Ajouter les Routes**
   ```php
   Route::resource('resource', 'ResourceController');
   ```

4. **Créer les Vues** correspondantes

5. **Tester** l'implémentation

### Points d'Extension Courants

- **Authentification** : À implémenter via `Auth` middleware dans Laravel
- **Autorisation** : Utiliser les `Policies` pour les permissions
- **Validation** : Utiliser les `FormRequest` classes
- **API** : Mettre en place des ressources JSON

### Environnement de Développement

- Base de données : SQLite (local) pour la dev, configurable dans `.env`
- Mail : Log driver pour le développement
- Cache : File driver pour la simplicité

### Debugging

- Logs disponibles dans `storage/logs/`
- Laravel Tinker : `php artisan tinker`
- Debug Mode : Activé dans `.env` (APP_DEBUG=true)
