# 📚 Bibliothèque — Laravel CRUD avec Foreign Key

![Laravel](https://img.shields.io/badge/Laravel-v12-red?logo=laravel)
![MySQL](https://img.shields.io/badge/MySQL-v9.6-blue?logo=mysql)
![PHP](https://img.shields.io/badge/PHP-8.x-purple?logo=php)
![Bootstrap](https://img.shields.io/badge/Bootstrap-v5.3-orange?logo=bootstrap)

---

## 🎯 Objectif du projet

Ce projet est une application web de **gestion d'une bibliothèque** développée avec **Laravel 12** et **MySQL**.

Elle permet de gérer des **auteurs** et leurs **livres** avec une relation **Foreign Key** (clé étrangère) :

> 👤 Un auteur peut avoir **plusieurs livres**
> 📖 Un livre appartient à **un seul auteur**

### Opérations CRUD disponibles :

| Opération | Auteurs | Livres |
|---|---|---|
| ✅ Create | Ajouter un auteur | Ajouter un livre |
| ✅ Read | Lister les auteurs | Lister les livres |
| ✅ Update | Modifier un auteur | Modifier un livre |
| ✅ Delete | Supprimer un auteur | Supprimer un livre |

---

## 🛠️ Technologies utilisées

| Technologie | Version | Rôle |
|---|---|---|
| Laravel | 12.x | Framework PHP backend |
| MySQL | 9.6 | Base de données relationnelle |
| PHP | 8.x | Langage de programmation |
| Bootstrap | 5.3 | Interface utilisateur responsive |
| Blade | - | Moteur de templates Laravel |
| Eloquent ORM | - | Gestion des relations entre tables |

---

## 🗄️ Structure de la base de données

### Table `auteurs`

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT AUTO_INCREMENT | Identifiant unique |
| nom | VARCHAR(100) | Nom de l'auteur |
| prenom | VARCHAR(100) | Prénom de l'auteur |
| nationalite | VARCHAR(100) | Nationalité |
| created_at | TIMESTAMP | Date de création |
| updated_at | TIMESTAMP | Date de modification |

### Table `livres`

| Colonne | Type | Description |
|---|---|---|
| id | BIGINT AUTO_INCREMENT | Identifiant unique |
| titre | VARCHAR(200) | Titre du livre |
| genre | VARCHAR(100) | Genre littéraire |
| prix | DECIMAL(8,2) | Prix en DH |
| annee | INTEGER | Année de publication |
| **auteur_id** | BIGINT (🔑 FK) | Référence vers auteurs.id |
| created_at | TIMESTAMP | Date de création |
| updated_at | TIMESTAMP | Date de modification |

### Relation Foreign Key

```sql
FOREIGN KEY (auteur_id)
    REFERENCES auteurs(id)
    ON DELETE CASCADE
```

> ⚠️ Si un auteur est supprimé, tous ses livres sont automatiquement supprimés

---

## 📁 Structure du projet

```
bibliotheque/
├── app/
│   ├── Http/Controllers/
│   │   ├── AuteurController.php     ← CRUD Auteurs
│   │   └── LivreController.php      ← CRUD Livres
│   └── Models/
│       ├── Auteur.php               ← hasMany(Livre)
│       └── Livre.php                ← belongsTo(Auteur)
├── database/
│   └── migrations/
│       ├── xxxx_create_auteurs_table.php
│       └── xxxx_create_livres_table.php
├── resources/
│   └── views/
│       ├── layout.blade.php         ← Template principal
│       ├── auteurs/
│       │   ├── index.blade.php      ← Liste auteurs
│       │   ├── create.blade.php     ← Formulaire ajout
│       │   └── edit.blade.php       ← Formulaire modification
│       └── livres/
│           ├── index.blade.php      ← Liste livres
│           ├── create.blade.php     ← Formulaire ajout
│           └── edit.blade.php       ← Formulaire modification
├── routes/
│   └── web.php                      ← Routes de l'application
└── .env                             ← Configuration (non pushé)
```

---

## 🛣️ Routes disponibles

### Auteurs
| Méthode | URL | Action | Description |
|---|---|---|---|
| GET | `/auteurs` | index | Liste des auteurs |
| GET | `/auteurs/create` | create | Formulaire ajout |
| POST | `/auteurs` | store | Enregistrer |
| GET | `/auteurs/{id}/edit` | edit | Formulaire modification |
| PUT | `/auteurs/{id}` | update | Mettre à jour |
| DELETE | `/auteurs/{id}` | destroy | Supprimer |

### Livres
| Méthode | URL | Action | Description |
|---|---|---|---|
| GET | `/livres` | index | Liste des livres |
| GET | `/livres/create` | create | Formulaire ajout |
| POST | `/livres` | store | Enregistrer |
| GET | `/livres/{id}/edit` | edit | Formulaire modification |
| PUT | `/livres/{id}` | update | Mettre à jour |
| DELETE | `/livres/{id}` | destroy | Supprimer |

---

## 🔗 Relations Eloquent utilisées

### Dans `Auteur.php`
```php
// Un auteur a plusieurs livres
public function livres()
{
    return $this->hasMany(Livre::class);
}
```

### Dans `Livre.php`
```php
// Un livre appartient à un auteur
public function auteur()
{
    return $this->belongsTo(Auteur::class);
}
```

---

## 🚀 Étapes d'installation

### 1. Cloner le projet
```bash
git clone https://github.com/TonUsername/bibliotheque.git
cd bibliotheque
```

### 2. Installer les dépendances
```bash
composer install
```

### 3. Copier le fichier .env
```bash
cp .env.example .env
```

### 4. Configurer la base de données dans `.env`
```env
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=bibliotheque
DB_USERNAME=root
DB_PASSWORD=ton_mot_de_passe
```

### 5. Créer la base de données MySQL
```sql
CREATE DATABASE bibliotheque CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;
```

### 6. Générer la clé de l'application
```bash
php artisan key:generate
```

### 7. Lancer les migrations
```bash
php artisan migrate
```

### 8. Insérer les données de test
```sql
-- Auteurs
INSERT INTO auteurs (nom, prenom, nationalite, created_at, updated_at) VALUES
('Hugo',        'Victor',  'Française',    NOW(), NOW()),
('Camus',       'Albert',  'Française',    NOW(), NOW()),
('Rowling',     'J.K.',    'Britannique',  NOW(), NOW()),
('Dostoievski', 'Fiodor',  'Russe',        NOW(), NOW());

-- Livres
INSERT INTO livres (titre, genre, prix, annee, auteur_id, created_at, updated_at) VALUES
('Les Miserables',      'Roman',    150.00, 1862, 1, NOW(), NOW()),
('Notre-Dame de Paris', 'Roman',    120.00, 1831, 1, NOW(), NOW()),
('L etranger',          'Roman',     95.00, 1942, 2, NOW(), NOW()),
('La Peste',            'Roman',    110.00, 1947, 2, NOW(), NOW()),
('Harry Potter T1',     'Roman',    180.00, 1997, 3, NOW(), NOW()),
('Crime et Chatiment',  'Policier', 130.00, 1866, 4, NOW(), NOW());
```

### 9. Démarrer le serveur
```bash
php artisan serve
```

### 10. Ouvrir dans le navigateur
```
http://127.0.0.1:8000
```

---

## 💡 Concepts Laravel appris

| Concept | Description |
|---|---|
| `foreignId()->constrained()` | Clé étrangère dans migration |
| `hasMany()` | Relation un-à-plusieurs |
| `belongsTo()` | Relation inverse |
| `with('auteur')` | Eager Loading (évite N+1 queries) |
| `withCount('livres')` | Compter les livres par auteur |
| `onDelete('cascade')` | Suppression automatique en cascade |
| `Route::resource()` | Génère les 6 routes CRUD en une ligne |
| Validation Laravel | `required`, `exists`, `numeric`, etc. |

---

## 🧪 Données de test incluses

- 👤 **4 auteurs** : Victor Hugo, Albert Camus, J.K. Rowling, Fiodor Dostoïevski
- 📖 **6 livres** liés aux auteurs via `auteur_id`

---

## 👨‍💻 Auteur

Développé dans le cadre d'un exercice pratique Laravel CRUD avec Foreign Key.

---

## 📄 Licence

Ce projet est open source — libre d'utilisation pour l'apprentissage.