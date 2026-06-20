# 🛒 MonShop – Mini Site E-Commerce PHP/MySQL
## Projet ENASTIC – L2 DAWN & ASRS 2025-2026

---

## 📁 Structure des fichiers

```
ecommerce/
├── ecombd.sql          ← Script SQL (créer la base + tables + données)
├── connexion_bd.php    ← Connexion à la base de données (à configurer)
├── header.php          ← En-tête et navigation (inclus partout)
├── footer.php          ← Pied de page (inclus partout)
│
├── index.php           ← Page d'accueil (liste des articles)
├── catalogue.php       ← Détail d'un article + ajout au panier
├── panier.php          ← Panier virtuel (ajout, modification, suppression)
├── commandes.php       ← Historique des commandes client
│
├── inscription.php     ← Formulaire d'inscription
├── insertion.php       ← Traitement de l'inscription (enregistrement BDD)
├── connexion.php       ← Formulaire de connexion
├── traitement.php      ← Vérification identifiants et session
├── deconnexion.php     ← Déconnexion (destruction session)
│
├── recherche.php       ← Recherche d'articles par fourchette de prix
├── tri.php             ← Tri des articles par type/catégorie
│
└── images/             ← Dossier pour les photos des articles
```

---

## ⚙️ Installation

### Étape 1 – Prérequis
- Installer **WAMP** (Windows) ou **XAMPP** ou **LAMP** (Linux)
- PHP 7.4+ et MySQL 5.7+

### Étape 2 – Base de données
1. Ouvrir **phpMyAdmin** → `http://localhost/phpmyadmin`
2. Cliquer sur **« Importer »**
3. Choisir le fichier `ecombd.sql`
4. Cliquer **« Exécuter »**

Cela crée :
- La base `ecombd`
- Les 4 tables : `clients`, `articles`, `commandes`, `ligne_commandes`
- 14 articles de démonstration

### Étape 3 – Configurer la connexion
Ouvrir `connexion_bd.php` et modifier si nécessaire :
```php
$host     = "localhost";   // Adresse du serveur MySQL
$dbname   = "ecombd";     // Nom de la base
$user     = "root";        // Nom d'utilisateur MySQL
$password = "";            // Mot de passe MySQL (vide par défaut sur WAMP/XAMPP)
```

### Étape 4 – Copier les fichiers
Copier tout le dossier `ecommerce/` dans :
- WAMP : `C:\wamp64\www\ecommerce\`
- XAMPP : `C:\xampp\htdocs\ecommerce\`

### Étape 5 – Lancer le site
Ouvrir le navigateur : `http://localhost/ecommerce/index.php`

### Étape 6 – Ajouter les images (optionnel)
Placer les photos des articles dans le dossier `images/`.
Sans images, des icônes emoji s'affichent automatiquement.

---

## 🗄️ Structure de la base de données

### Table `clients`
| Champ   | Type         | Description            |
|---------|--------------|------------------------|
| id      | INT UNSIGNED | Clé primaire (AUTO)    |
| nom     | VARCHAR(255) | Nom du client          |
| prenom  | VARCHAR(255) | Prénom du client       |
| adresse | VARCHAR(255) | Adresse postale        |
| ville   | VARCHAR(255) | Ville                  |
| email   | VARCHAR(255) | E-mail (unique)        |
| passwrd | VARCHAR(255) | Mot de passe (hashé)   |

### Table `articles`
| Champ       | Type         | Description          |
|-------------|--------------|----------------------|
| id          | INT UNSIGNED | Clé primaire (AUTO)  |
| nom         | VARCHAR(255) | Nom de l'article     |
| type        | VARCHAR(255) | Catégorie            |
| prix        | INT UNSIGNED | Prix en FCFA         |
| description | TEXT         | Description détaillée|
| photo       | VARCHAR(255) | Nom du fichier image |

### Table `commandes`
| Champ         | Type         | Description                  |
|---------------|--------------|------------------------------|
| id            | INT UNSIGNED | Clé primaire (AUTO)          |
| id_client     | INT UNSIGNED | Clé étrangère → clients.id   |
| date_commande | DATE         | Date de la commande          |

### Table `ligne_commandes`
| Champ       | Type         | Description                    |
|-------------|--------------|--------------------------------|
| id_commande | INT UNSIGNED | Clé étrangère → commandes.id   |
| id_article  | INT UNSIGNED | Clé étrangère → articles.id    |
| quantite    | INT UNSIGNED | Quantité commandée             |
| total       | INT UNSIGNED | Sous-total ligne (prix × qté)  |

---

## 🔄 Parcours client

1. **Accueil** (`index.php`) → voir tous les articles avec photo et prix
2. **Catalogue** (`catalogue.php?id=X`) → détails + ajouter au panier
3. **Panier** (`panier.php`) → modifier quantités, supprimer, valider
4. **Connexion** (`connexion.php`) → se connecter ou s'inscrire
5. **Commandes** (`commandes.php`) → historique + validation + impression

---

## 🔐 Sécurité
- Mots de passe hashés avec `password_hash()` (bcrypt)
- Requêtes préparées PDO (protection contre les injections SQL)
- `htmlspecialchars()` sur tous les affichages (protection XSS)
- Validation des données côté serveur
