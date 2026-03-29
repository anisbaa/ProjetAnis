# Hadir - Système de Gestion de Stock

Hadir est une application web légère de gestion de stock développée en PHP. Elle permet de gérer les produits, les catégories (familles) et les accès administrateurs de manière intuitive.

## Fonctionnalités
- **Tableau de Bord** : Vue d'ensemble des modules.
- **Gestion des Produits** : Ajout, modification, suppression et consultation de l'inventaire.
- **Gestion des Familles** : Catégorisation des produits.
- **Gestion des Utilisateurs** : Contrôle des accès administratifs.
- **Authentification** : Système de connexion sécurisé pour les administrateurs.

## Technologies Utilisées
- **Backend** : PHP 7.4+
- **Base de données** : MySQL / MariaDB
- **Frontend** : HTML5, CSS3 Moderne (Glassmorphism), FontAwesome 6

## Installation

### 1. Prérequis
- Un serveur local (WAMP, XAMPP, MAMP) ou un hébergement web avec PHP et MySQL.

### 2. Configuration de la Base de Données
1. Créez une base de données nommée `magasin`.
2. Importez le fichier `database.sql` situé à la racine du projet.

### 3. Configuration de l'Application
Modifiez le fichier `config/db.php` pour renseigner vos identifiants si nécessaire :
```php
$host = 'localhost';
$dbname = 'magasin';
$username = 'votre_utilisateur';
$password = 'votre_mot_de_pas_se';
```

### 4. Lancement
Placez le dossier dans votre répertoire `www` ou `htdocs` et accédez à `http://localhost/ProjetAnis` via votre navigateur.

## Auteur
[anisbaa](https://github.com/anisbaa/)
