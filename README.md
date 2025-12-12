# 🏠 Application de Réservations Immobilières

Application Laravel pour gérer les réservations de propriétés immobilières avec une interface utilisateur moderne et un panel d'administration complet.

---

## 📦 Technologies Utilisées

- **Laravel 11** - Framework PHP
- **Laravel Breeze** - Système d'authentification
- **Livewire 3** - Composants interactifs
- **Filament 3** - Panel d'administration
- **TailwindCSS** - Design moderne
- **MySQL** - Base de données

---

## 🚀 Installation Rapide

### 1️⃣ Prérequis
Assurez-vous d'avoir installé :
- PHP 8.1 ou supérieur
- Composer
- Node.js et NPM
- MySQL
- Git

### 2️⃣ Cloner et Installer

```bash
# Cloner le projet
git clone <url-du-repo>
cd laravel-test

# Installer les dépendances PHP
composer install

# Installer les dépendances JavaScript
npm install
```

### 3️⃣ Configuration

```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé de l'application
php artisan key:generate
```

### 4️⃣ Base de Données

**Modifier le fichier `.env` :**
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_test
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

**Créer la base de données MySQL :**
```bash
mysql -u root -p
CREATE DATABASE laravel_test;
exit;
```

**Exécuter les migrations avec données de test :**
```bash
php artisan migrate --seed
```

### 5️⃣ Créer un Administrateur

```bash
php artisan make:filament-user
```
Suivez les instructions pour créer votre compte admin.

### 6️⃣ Lancer l'Application

**Terminal 1 - Serveur Laravel :**
```bash
php artisan serve
```

**Terminal 2 - Compilation des assets :**
```bash
npm run dev
```

---

## 🌐 Accès à l'Application

### Interface Utilisateur
- **URL** : http://localhost:8000
- **Compte de test** :
  - Email : `test@example.com`
  - Mot de passe : `password`

### Panel d'Administration
- **URL** : http://localhost:8000/admin
- Utilisez le compte créé avec `php artisan make:filament-user`

---

## 📊 Structure de la Base de Données

### Table `properties` (Propriétés)
| Champ | Type | Description |
|-------|------|-------------|
| id | bigint | Identifiant unique |
| name | string | Nom de la propriété |
| description | text | Description détaillée |
| price_per_night | decimal | Prix par nuit (€) |
| created_at | timestamp | Date de création |
| updated_at | timestamp | Date de modification |

### Table `bookings` (Réservations)
| Champ | Type | Description |
|-------|------|-------------|
| id | bigint | Identifiant unique |
| user_id | bigint | ID de l'utilisateur |
| property_id | bigint | ID de la propriété |
| start_date | date | Date de début |
| end_date | date | Date de fin |
| created_at | timestamp | Date de création |
| updated_at | timestamp | Date de modification |

---

## 🎯 Fonctionnalités Principales

### Pour les Utilisateurs
- ✅ Inscription et connexion
- ✅ Consultation des propriétés disponibles
- ✅ Réservation en temps réel avec Livewire
- ✅ Sélection des dates avec validation
- ✅ Calcul automatique du prix

### Pour les Administrateurs (Panel Filament)
- ✅ Gestion complète des propriétés (Créer, Lire, Modifier, Supprimer)
- ✅ Gestion des réservations
- ✅ Gestion des utilisateurs
- ✅ Recherche et filtres avancés
- ✅ Interface intuitive et responsive

---

## 📁 Organisation du Code

```
laravel-test/
├── app/
│   ├── Filament/Resources/     # Resources Filament (admin)
│   ├── Http/Controllers/       # Controllers
│   ├── Livewire/              # Composants Livewire
│   └── Models/                # Modèles (Property, Booking, User)
├── database/
│   ├── migrations/            # Migrations de la base de données
│   └── seeders/               # Données de test
├── resources/
│   ├── views/                 # Vues Blade
│   │   ├── components/        # Composants réutilisables
│   │   ├── livewire/         # Vues Livewire
│   │   └── properties/       # Pages des propriétés
│   └── css/                   # Styles TailwindCSS
└── routes/
    └── web.php                # Routes de l'application
```

---

## 🛠️ Commandes Utiles

### Développement
```bash
# Réinitialiser la base de données avec données de test
php artisan migrate:fresh --seed

# Créer un composant Livewire
php artisan make:livewire NomComposant

# Créer une resource Filament
php artisan make:filament-resource NomModele

# Vider le cache
php artisan cache:clear
php artisan config:clear
php artisan view:clear
```

### Assets
```bash
# Mode développement (avec watch)
npm run dev

# Compilation pour production
npm run build
```

---

## 🎨 Personnalisation TailwindCSS

Les couleurs personnalisées sont définies dans `tailwind.config.js` :

```javascript
colors: {
    primary: '#1E40AF',    // Bleu
    secondary: '#9333EA',  // Violet
}
```

---

## 🐛 Dépannage

### Erreur "Class not found"
```bash
composer dump-autoload
```

### Erreur de permissions
```bash
chmod -R 775 storage bootstrap/cache
```

### Problème avec npm
```bash
rm -rf node_modules package-lock.json
npm install
```

### Base de données non accessible
- Vérifiez les paramètres dans `.env`
- Vérifiez que MySQL est démarré
- Vérifiez que la base de données existe

---

## 📸 Captures d'Écran à Prendre

Pour la présentation du projet, prenez des captures d'écran de :

1. **Page d'accueil** - Liste des propriétés
2. **Page de détail** - Une propriété avec formulaire de réservation
3. **Panel Filament** - Dashboard
4. **Panel Filament** - Liste des propriétés
5. **Panel Filament** - Formulaire de création de propriété
6. **Panel Filament** - Liste des réservations
7. **Panel Filament** - Formulaire de création de réservation

---

## 🔐 Comptes de Test

Après `php artisan migrate --seed`, vous aurez :

**Utilisateur :**
- Email : `test@example.com`
- Mot de passe : `password`

**Propriétés :**
- 3 propriétés de test sont créées automatiquement

---

## 📝 Tests Manuels à Effectuer

### ✅ Checklist de Vérification

**Interface Utilisateur :**
- [ ] Inscription d'un nouvel utilisateur
- [ ] Connexion avec compte existant
- [ ] Affichage de la liste des propriétés
- [ ] Affichage du détail d'une propriété
- [ ] Création d'une réservation via Livewire
- [ ] Vérification du calcul du prix
- [ ] Validation des dates

**Panel Admin :**
- [ ] Connexion au panel Filament
- [ ] Création d'une nouvelle propriété
- [ ] Modification d'une propriété existante
- [ ] Suppression d'une propriété
- [ ] Création d'une réservation
- [ ] Modification d'une réservation
- [ ] Filtres et recherches

---

## 🚨 Points Importants

### ⚠️ Avant de Pousser sur Git
```bash
# Ne pas commiter les fichiers sensibles
.env
/vendor/
/node_modules/
```

### ⚠️ En Production
- Modifier `APP_ENV=production` dans `.env`
- Modifier `APP_DEBUG=false` dans `.env`
- Compiler les assets : `npm run build`
- Configurer correctement la base de données de production

---

## 📧 Contact

Pour toute question sur le projet :
- **Email** : rh@innovqube.com

---

## 🎓 Ressources Utiles

- [Documentation Laravel](https://laravel.com/docs)
- [Documentation Livewire](https://livewire.laravel.com)
- [Documentation Filament](https://filamentphp.com/docs)
- [Documentation TailwindCSS](https://tailwindcss.com/docs)

---

## ✅ Checklist de Déploiement

- [ ] Code testé localement
- [ ] Base de données migrée
- [ ] Données de test insérées
- [ ] Compte admin créé
- [ ] Captures d'écran prises
- [ ] README vérifié
- [ ] Code poussé sur Git
- [ ] Documentation envoyée à rh@innovqube.com

---

**Projet développé par devakowakou pour InnovQube** 🚀
