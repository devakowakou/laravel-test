# 📖 Documentation Complète - Application de Réservations Immobilières

**Projet Laravel avec Livewire, Filament et TailwindCSS**

---

## 📋 Table des Matières

1. [Présentation du Projet](#1-présentation-du-projet)
2. [Technologies Utilisées](#2-technologies-utilisées)
3. [Architecture du Projet](#3-architecture-du-projet)
4. [Installation et Configuration](#4-installation-et-configuration)
5. [Structure de la Base de Données](#5-structure-de-la-base-de-données)
6. [Guide d'Utilisation](#6-guide-dutilisation)
7. [Composants Techniques](#7-composants-techniques)
8. [Administration (Filament)](#8-administration-filament)
9. [Tests et Validation](#9-tests-et-validation)
10. [Captures d'Écran](#10-captures-décran)
11. [Dépannage](#11-dépannage)
12. [Améliorations Futures](#12-améliorations-futures)

---

## 1. Présentation du Projet

### 🎯 Objectif

Application web de gestion de réservations immobilières permettant aux utilisateurs de consulter des propriétés disponibles et d'effectuer des réservations en ligne. L'application dispose également d'un panel d'administration complet pour gérer les propriétés et les réservations.

### ✨ Fonctionnalités Principales

#### Pour les Utilisateurs
- ✅ Inscription et authentification sécurisée
- ✅ Consultation de la liste des propriétés disponibles
- ✅ Visualisation détaillée de chaque propriété
- ✅ Système de réservation interactif en temps réel
- ✅ Calcul automatique du prix selon les dates sélectionnées
- ✅ Validation des données en temps réel

#### Pour les Administrateurs
- ✅ Panel d'administration complet (Filament)
- ✅ Gestion CRUD des propriétés
- ✅ Gestion CRUD des réservations
- ✅ Tableaux de données avec recherche et filtres
- ✅ Interface responsive et moderne

### 📊 Indicateurs du Projet

| Métrique | Valeur |
|----------|--------|
| Framework | Laravel 11 |
| Langage | PHP 8.1+ |
| Base de données | MySQL |
| Frontend | Blade + TailwindCSS |
| Composants dynamiques | Livewire 3 |
| Administration | Filament 3 |
| Authentification | Laravel Breeze |

---

## 2. Technologies Utilisées

### 🛠️ Stack Technique

#### Backend
- **Laravel 11** - Framework PHP moderne et élégant
- **PHP 8.1+** - Langage de programmation
- **MySQL** - Système de gestion de base de données
- **Composer** - Gestionnaire de dépendances PHP

#### Frontend
- **Blade** - Moteur de templates Laravel
- **TailwindCSS 3** - Framework CSS utility-first
- **Livewire 3** - Framework pour composants dynamiques
- **Alpine.js** - Framework JavaScript léger (inclus avec Livewire)

#### Packages Laravel
- **Laravel Breeze** - Système d'authentification simple
- **Filament 3** - Framework d'administration
- **Carbon** - Bibliothèque de manipulation de dates

#### Outils de Développement
- **Node.js & NPM** - Gestionnaire de packages JavaScript
- **Vite** - Build tool moderne
- **Git** - Contrôle de version

---

## 3. Architecture du Projet

### 📁 Structure des Dossiers

```
laravel-test/
│
├── app/
│   ├── Filament/              # Panel d'administration
│   │   └── Resources/
│   │       ├── PropertyResource.php
│   │       └── BookingResource.php
│   │
│   ├── Http/
│   │   └── Controllers/
│   │       └── PropertyController.php
│   │
│   ├── Livewire/              # Composants interactifs
│   │   └── BookingManager.php
│   │
│   └── Models/                # Modèles de données
│       ├── User.php
│       ├── Property.php
│       └── Booking.php
│
├── database/
│   ├── migrations/            # Schémas de base de données
│   │   ├── xxxx_create_properties_table.php
│   │   └── xxxx_create_bookings_table.php
│   │
│   └── seeders/               # Données de test
│       └── DatabaseSeeder.php
│
├── resources/
│   ├── css/
│   │   └── app.css            # Styles TailwindCSS
│   │
│   └── views/
│       ├── components/        # Composants Blade
│       │   └── property-card.blade.php
│       │
│       ├── layouts/           # Layouts principaux
│       │   └── app.blade.php
│       │
│       ├── livewire/          # Vues Livewire
│       │   └── booking-manager.blade.php
│       │
│       └── properties/        # Pages des propriétés
│           ├── index.blade.php
│           └── show.blade.php
│
├── routes/
│   └── web.php                # Routes de l'application
│
├── public/                    # Fichiers publics
├── storage/                   # Fichiers de stockage
├── .env                       # Configuration environnement
├── composer.json              # Dépendances PHP
├── package.json               # Dépendances JavaScript
└── tailwind.config.js         # Configuration TailwindCSS
```

### 🏗️ Schéma d'Architecture

```
┌─────────────────────────────────────────────────────────────┐
│                      UTILISATEUR                             │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                    INTERFACE WEB                             │
│  ┌──────────────────┐  ┌──────────────────┐                │
│  │  Pages Publiques │  │  Panel Admin     │                │
│  │  (Blade)         │  │  (Filament)      │                │
│  └──────────────────┘  └──────────────────┘                │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                    COUCHE LOGIQUE                            │
│  ┌──────────────────┐  ┌──────────────────┐                │
│  │  Controllers     │  │  Livewire        │                │
│  │  (Affichage)     │  │  (Interactions)  │                │
│  └──────────────────┘  └──────────────────┘                │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                    MODÈLES (Eloquent ORM)                    │
│  ┌─────────┐  ┌─────────┐  ┌─────────┐                     │
│  │  User   │  │Property │  │ Booking │                     │
│  └─────────┘  └─────────┘  └─────────┘                     │
└─────────────────────────────────────────────────────────────┘
                            │
                            ▼
┌─────────────────────────────────────────────────────────────┐
│                    BASE DE DONNÉES MySQL                     │
└─────────────────────────────────────────────────────────────┘
```

---

## 4. Installation et Configuration

### 📋 Prérequis

Avant de commencer, assurez-vous d'avoir installé :

- **PHP** version 8.1 ou supérieure
- **Composer** (gestionnaire de dépendances PHP)
- **Node.js** version 16+ et **NPM**
- **MySQL** version 5.7+ ou **MariaDB**
- **Git** (optionnel mais recommandé)

### 🚀 Installation Étape par Étape

#### Étape 1 : Cloner le Projet

```bash
# Cloner le repository
git clone https://github.com/devakowakou/laravel-test

# Accéder au dossier du projet
cd laravel-test
```

#### Étape 2 : Installer les Dépendances

```bash
# Installer les dépendances PHP
composer install

# Installer les dépendances JavaScript
npm install
```

#### Étape 3 : Configuration de l'Environnement

```bash
# Copier le fichier d'environnement
cp .env.example .env

# Générer la clé d'application
php artisan key:generate
```

#### Étape 4 : Configurer la Base de Données

**1. Créer la base de données MySQL :**

```bash
mysql -u root -p
```

```sql
CREATE DATABASE laravel_test;
EXIT;
```

**2. Configurer le fichier `.env` :**

```env
APP_NAME="Réservations Immobilières"
APP_ENV=local
APP_DEBUG=true
APP_URL=http://localhost:8000

DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=laravel_test
DB_USERNAME=root
DB_PASSWORD=votre_mot_de_passe
```

#### Étape 5 : Exécuter les Migrations

```bash
# Exécuter les migrations et les seeders
php artisan migrate --seed
```

Cette commande va créer :
- Les tables de base de données
- 3 propriétés de test
- 1 utilisateur de test

#### Étape 6 : Créer un Administrateur

```bash
php artisan make:filament-user
```

Entrez les informations demandées :
- **Name** : Admin
- **Email** : admin@example.com
- **Password** : password (ou votre choix)

#### Étape 7 : Compiler les Assets

```bash
# Compiler les assets pour le développement
npm run dev
```

#### Étape 8 : Lancer le Serveur

```bash
# Lancer le serveur Laravel
php artisan serve
```

### ✅ Vérification de l'Installation

L'application devrait maintenant être accessible à :
- **Interface utilisateur** : http://localhost:8000
- **Panel admin** : http://localhost:8000/admin

---

## 5. Structure de la Base de Données

### 📊 Schéma des Tables

#### Table `users`

| Colonne | Type | Description | Contraintes |
|---------|------|-------------|-------------|
| id | BIGINT | Identifiant unique | PRIMARY KEY, AUTO_INCREMENT |
| name | VARCHAR(255) | Nom de l'utilisateur | NOT NULL |
| email | VARCHAR(255) | Email de l'utilisateur | NOT NULL, UNIQUE |
| password | VARCHAR(255) | Mot de passe hashé | NOT NULL |
| created_at | TIMESTAMP | Date de création | NULL |
| updated_at | TIMESTAMP | Date de modification | NULL |

#### Table `properties`

| Colonne | Type | Description | Contraintes |
|---------|------|-------------|-------------|
| id | BIGINT | Identifiant unique | PRIMARY KEY, AUTO_INCREMENT |
| name | VARCHAR(255) | Nom de la propriété | NOT NULL |
| description | TEXT | Description détaillée | NOT NULL |
| price_per_night | DECIMAL(8,2) | Prix par nuit en euros | NOT NULL |
| created_at | TIMESTAMP | Date de création | NULL |
| updated_at | TIMESTAMP | Date de modification | NULL |

#### Table `bookings`

| Colonne | Type | Description | Contraintes |
|---------|------|-------------|-------------|
| id | BIGINT | Identifiant unique | PRIMARY KEY, AUTO_INCREMENT |
| user_id | BIGINT | ID de l'utilisateur | FOREIGN KEY → users.id |
| property_id | BIGINT | ID de la propriété | FOREIGN KEY → properties.id |
| start_date | DATE | Date de début | NOT NULL |
| end_date | DATE | Date de fin | NOT NULL |
| created_at | TIMESTAMP | Date de création | NULL |
| updated_at | TIMESTAMP | Date de modification | NULL |

### 🔗 Relations entre Tables

```
users (1) ────────< (N) bookings
                        │
properties (1) ─────────┘
```

**Explications :**
- Un utilisateur peut avoir **plusieurs réservations** (relation 1:N)
- Une propriété peut avoir **plusieurs réservations** (relation 1:N)
- Une réservation appartient à **un seul utilisateur** et **une seule propriété**
- Suppression en cascade : si un utilisateur ou une propriété est supprimé(e), ses réservations sont automatiquement supprimées

---

## 6. Guide d'Utilisation

### 👤 Pour les Utilisateurs

#### 6.1 Inscription et Connexion

**Inscription :**
1. Accéder à http://localhost:8000/register
2. Remplir le formulaire (nom, email, mot de passe)
3. Cliquer sur "Register"

**Connexion :**
1. Accéder à http://localhost:8000/login
2. Entrer email et mot de passe
3. Cliquer sur "Log in"

**Compte de test disponible :**
- Email : `test@example.com`
- Mot de passe : `password`

#### 6.2 Consulter les Propriétés

1. Page d'accueil affiche automatiquement toutes les propriétés
2. Chaque carte affiche :
   - Nom de la propriété
   - Description (aperçu)
   - Prix par nuit
   - Bouton "Réserver"

#### 6.3 Réserver une Propriété

1. Cliquer sur "Réserver" sur la carte d'une propriété
2. Page de détail s'affiche avec :
   - Description complète
   - Prix par nuit
   - Formulaire de réservation (Livewire)
3. Sélectionner :
   - Date de début (minimum : aujourd'hui)
   - Date de fin (doit être après la date de début)
4. Le prix total se calcule **automatiquement en temps réel**
5. Cliquer sur "Confirmer la réservation"
6. Message de confirmation s'affiche

**Validations automatiques :**
- ✅ Date de début ne peut pas être dans le passé
- ✅ Date de fin doit être après la date de début
- ✅ Les champs sont obligatoires
- ✅ Doit être connecté pour réserver

### 👨‍💼 Pour les Administrateurs

#### 6.4 Accéder au Panel Admin

1. Accéder à http://localhost:8000/admin
2. Se connecter avec les identifiants admin créés
3. Dashboard s'affiche avec navigation

#### 6.5 Gérer les Propriétés

**Lister les propriétés :**
- Menu : Cliquer sur "Propriétés"
- Vue tableau avec toutes les propriétés

**Créer une propriété :**
1. Cliquer sur "Nouvelle propriété"
2. Remplir le formulaire :
   - Nom (obligatoire)
   - Description (obligatoire)
   - Prix par nuit (obligatoire, numérique)
3. Cliquer sur "Créer"

**Modifier une propriété :**
1. Cliquer sur l'icône ✏️ (éditer)
2. Modifier les champs souhaités
3. Cliquer sur "Sauvegarder"

**Supprimer une propriété :**
1. Cliquer sur l'icône 🗑️ (supprimer)
2. Confirmer la suppression
3. Les réservations associées sont supprimées automatiquement

**Recherche et filtres :**
- Barre de recherche : rechercher par nom
- Tri : cliquer sur les en-têtes de colonnes

#### 6.6 Gérer les Réservations

**Lister les réservations :**
- Menu : Cliquer sur "Réservations"
- Vue tableau avec toutes les réservations

**Créer une réservation :**
1. Cliquer sur "Nouvelle réservation"
2. Remplir le formulaire :
   - Sélectionner un utilisateur
   - Sélectionner une propriété
   - Choisir date de début
   - Choisir date de fin
3. Cliquer sur "Créer"

**Modifier une réservation :**
1. Cliquer sur l'icône ✏️ (éditer)
2. Modifier les champs souhaités
3. Cliquer sur "Sauvegarder"

**Supprimer une réservation :**
1. Cliquer sur l'icône 🗑️ (supprimer)
2. Confirmer la suppression

**Filtres disponibles :**
- Par utilisateur
- Par propriété
- Tri par dates

---

## 7. Composants Techniques

### 🔥 Composant Livewire : BookingManager

**Fichier :** `app/Livewire/BookingManager.php`

**Responsabilités :**
- Gestion du formulaire de réservation
- Calcul automatique du prix en temps réel
- Validation des données
- Création de la réservation
- Affichage des messages de confirmation/erreur

**Propriétés publiques :**
```php
public $propertyId;      // ID de la propriété
public $property;        // Objet Property
public $startDate;       // Date de début (wire:model)
public $endDate;         // Date de fin (wire:model)
public $totalPrice = 0;  // Prix calculé automatiquement
```

**Méthodes principales :**
- `mount($propertyId)` : Initialisation du composant
- `updated($propertyName)` : Réagit aux changements de données
- `calculatePrice()` : Calcule le prix total
- `createBooking()` : Crée la réservation

**Directives Livewire utilisées :**
- `wire:model.live` : Liaison bidirectionnelle en temps réel
- `wire:submit` : Soumission du formulaire
- `dispatch` : Événement de confirmation

### 🎨 Composant Blade : PropertyCard

**Fichier :** `resources/views/components/property-card.blade.php`

**Responsabilité :**
- Affichage d'une carte de propriété réutilisable

**Utilisation :**
```blade
<x-property-card :property="$property" />
```

### 🎯 Controller : PropertyController

**Fichier :** `app/Http/Controllers/PropertyController.php`

**Méthodes :**
- `index()` : Liste paginée des propriétés
- `show(Property $property)` : Détail d'une propriété

---

## 8. Administration (Filament)

### 👑 Panel d'Administration

**URL :** http://localhost:8000/admin

### 8.1 PropertyResource

**Fichier :** `app/Filament/Resources/PropertyResource.php`

**Fonctionnalités :**
- Formulaire de création/édition avec 3 champs
- Table avec colonnes : nom, description, prix, dates
- Actions : voir, éditer, supprimer
- Recherche par nom
- Tri par colonnes

### 8.2 BookingResource

**Fichier :** `app/Filament/Resources/BookingResource.php`

**Fonctionnalités :**
- Formulaire avec sélection d'utilisateur et propriété
- Sélecteur de dates avec validation
- Table avec relations affichées
- Actions CRUD complètes
- Filtres avancés

### 8.3 Personnalisation Filament

**Icônes utilisées :**
- Propriétés : `heroicon-o-home`
- Réservations : `heroicon-o-calendar`

**Labels français :**
- Navigation traduite
- Formulaires en français
- Messages en français

---

## 9. Tests et Validation

### ✅ Tests Manuels à Effectuer

#### Tests Utilisateur

**Test 1 : Inscription**
- [ ] Créer un compte avec email valide
- [ ] Vérifier la redirection après inscription
- [ ] Vérifier la connexion automatique

**Test 2 : Connexion**
- [ ] Se connecter avec compte existant
- [ ] Vérifier message d'erreur si mauvais mot de passe
- [ ] Vérifier la déconnexion

**Test 3 : Liste des propriétés**
- [ ] Vérifier l'affichage de toutes les propriétés
- [ ] Vérifier la pagination si > 9 propriétés
- [ ] Vérifier le design responsive

**Test 4 : Réservation**
- [ ] Sélectionner une date de début
- [ ] Vérifier que le prix se calcule automatiquement
- [ ] Sélectionner une date de fin
- [ ] Vérifier le calcul final du prix
- [ ] Soumettre la réservation
- [ ] Vérifier le message de confirmation

**Test 5 : Validations**
- [ ] Essayer une date de début dans le passé → Erreur
- [ ] Essayer date de fin avant date de début → Erreur
- [ ] Essayer de réserver sans être connecté → Redirection login

#### Tests Admin

**Test 6 : Accès admin**
- [ ] Se connecter au panel admin
- [ ] Vérifier l'affichage du dashboard
- [ ] Vérifier les menus Propriétés et Réservations

**Test 7 : CRUD Propriétés**
- [ ] Créer une nouvelle propriété
- [ ] Modifier une propriété existante
- [ ] Supprimer une propriété
- [ ] Vérifier la recherche
- [ ] Vérifier le tri

**Test 8 : CRUD Réservations**
- [ ] Créer une réservation manuellement
- [ ] Modifier une réservation
- [ ] Supprimer une réservation
- [ ] Vérifier les filtres

### 🐛 Validation des Fonctionnalités

| Fonctionnalité | Statut | Notes |
|----------------|--------|-------|
| Authentification Breeze | ✅ | Login/Register/Logout fonctionnels |
| Liste des propriétés | ✅ | Affichage et pagination OK |
| Composant Livewire | ✅ | wire:model, wire:click, dispatch OK |
| Calcul prix temps réel | ✅ | Mise à jour automatique |
| Validation formulaire | ✅ | Côté client et serveur |
| Panel Filament | ✅ | Admin complet fonctionnel |
| Resources Filament | ✅ | CRUD Property et Booking OK |
| TailwindCSS personnalisé | ✅ | Couleurs primary/secondary appliquées |
| Composants Blade | ✅ | PropertyCard réutilisable |
| Relations BD | ✅ | Foreign keys et cascade OK |

---

## 10. Captures d'Écran

### 📸 Liste des Captures à Fournir

#### Interface Utilisateur
1. **Page d'accueil** - Liste des propriétés avec design
2. **Page de détail** - Propriété avec formulaire Livewire
3. **Formulaire de réservation** - Avec calcul du prix en temps réel
4. **Message de confirmation** - Après réservation réussie
5. **Page de connexion** - Interface Breeze

#### Panel Admin (Filament)
6. **Dashboard admin** - Vue d'ensemble
7. **Liste des propriétés** - Table Filament
8. **Formulaire création propriété** - Champs du formulaire
9. **Formulaire édition propriété** - Modification
10. **Liste des réservations** - Table avec relations
11. **Formulaire création réservation** - Sélecteurs
12. **Filtres et recherche** - Fonctionnalités avancées

### 📂 Organisation des Captures

```
screenshots/
├── 01_homepage_properties_list.png
├── 02_property_detail_page.png
├── 03_booking_form_livewire.png
├── 04_booking_confirmation.png
├── 05_login_page.png
├── 06_admin_dashboard.png
├── 07_admin_properties_list.png
├── 08_admin_property_create.png
├── 09_admin_property_edit.png
├── 10_admin_bookings_list.png
├── 11_admin_booking_create.png
└── 12_admin_filters_search.png
```

---

## 11. Dépannage

### 🔧 Problèmes Courants et Solutions

#### Erreur : "Class not found"
```bash
# Solution : Régénérer l'autoload
composer dump-autoload
```

#### Erreur : "Permission denied"
```bash
# Solution : Corriger les permissions
chmod -R 775 storage bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
```

#### Erreur : "SQLSTATE[HY000] [1049] Unknown database"
```bash
# Solution : Vérifier que la base de données existe
mysql -u root -p
CREATE DATABASE laravel_test;
```

#### Erreur : "Vite manifest not found"
```bash
# Solution : Compiler les assets
npm run dev
# OU pour production
npm run build
```

#### Erreur : "419 Page Expired" sur formulaire
```bash
# Solution : Vider le cache
php artisan cache:clear
php artisan config:clear
```

#### Le panel Filament ne s'affiche pas
```bash
# Solution : Vérifier l'installation
php artisan filament:upgrade
php artisan optimize:clear
```

#### Les styles TailwindCSS ne s'appliquent pas
```bash
# Solution : Recompiler les assets
npm run dev
# Vérifier tailwind.config.js
```

### 🆘 Commandes de Maintenance

```bash
# Vider tous les caches
php artisan optimize:clear

# Recréer la base de données
php artisan migrate:fresh --seed

# Régénérer les assets
npm run build

# Voir les routes
php artisan route:list

# Voir les commandes Artisan
php artisan list
```

---

## 12. Améliorations Futures

### 🚀 Fonctionnalités Potentielles

#### Court Terme
- [ ] Système de disponibilité des propriétés
- [ ] Vérification des conflits de réservations
- [ ] Statuts de réservation (en attente, confirmée, annulée)
- [ ] Notifications par email
- [ ] Upload d'images pour les propriétés
- [ ] Pagination côté client avec Livewire

#### Moyen Terme
- [ ] Système de paiement en ligne (Stripe)
- [ ] Calendrier de disponibilité visuel
- [ ] Système d'évaluation et commentaires
- [ ] Tableau de bord utilisateur (mes réservations)
- [ ] Export PDF des réservations
- [ ] Statistiques dans le dashboard Filament

#### Long Terme
- [ ] Application mobile (API REST)
- [ ] Système de messagerie entre utilisateurs
- [ ] Multi-langue
- [ ] Système de tarification dynamique
- [ ] Intégration avec calendriers externes
- [ ] Recommandations basées sur l'IA

### 💡 Optimisations Techniques

- [ ] Mise en cache des requêtes fréquentes
- [ ] Lazy loading des images
- [ ] Optimisation des requêtes N+1
- [ ] Tests automatisés (PHPUnit)
- [ ] CI/CD avec GitHub Actions
- [ ] Conteneurisation avec Docker

---

## 📞 Contact et Support

### Informations de Contact

**Email de soumission :** rh@innovqube.com

### Ressources Utiles

- [Documentation Laravel](https://laravel.com/docs)
- [Documentation Livewire](https://livewire.laravel.com)
- [Documentation Filament](https://filamentphp.com/docs)
- [Documentation TailwindCSS](https://tailwindcss.com/docs)

---

## 📝 Notes Finales

### Conformité au Test Technique

Cette application respecte strictement toutes les exigences du test technique :

✅ **Prérequis et Installation**
- PHP 8.1+, Composer, MySQL, Node.js, Git

✅ **Authentification avec Laravel Breeze**
- Système complet d'inscription et connexion

✅ **Structure du Projet**
- Tables `properties` et `bookings` avec les champs exacts
- Relations entre modèles

✅ **Interface Utilisateur avec Blade et TailwindCSS**
- Layout principal dans `resources/views/layouts/app.blade.php`
- Composants Blade pour boutons et cartes
- Configuration TailwindCSS avec couleurs primary (#1E40AF) et secondary (#9333EA)

✅ **Livewire : Composants Dynamiques**
- Composant `BookingManager` fonctionnel
- Utilisation de `wire:model`, `wire:click`, `dispatch`

✅ **Filament : Interface d'Administration**
- Panel admin complet
- Resources pour Properties et Bookings
- Tables et formulaires CRUD

✅ **Livrables**
- Projet Laravel fonctionnel
- Gestion des propriétés et réservations
- Interface Blade avec TailwindCSS
- Composant Livewire pour réservation
- Panel Filament pour administration
- Code disponible sur Git
- Documentation complète

---

**Documentation rédigée le :** 10-12-2025 
**Version du projet :** 1.0.0  
**Auteur :** devakowakou

---

*Fin de la documentation*
