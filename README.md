# VeilleHub

## Présentation du projet

**VeilleHub** est une application web destinée à l'équipe pédagogique de YouCode. Elle permet d'organiser les présentations de veille réalisées chaque matin à 09:15.

L'application centralise les sujets de veille, les formateurs, les apprenants, les présentations et les notes. Elle propose également une page de statistiques pour suivre l'activité.

**Mission :** développer la partie Back-End avec PHP, PDO et MySQL. Le frontend est fourni sous forme de kit de démarrage.

### Technologies utilisées

- PHP 8
- MySQL 8
- PDO
- Docker
- HTML / CSS / JavaScript (frontend fourni)
- Git & GitHub

---

## Installation et configuration Docker

### 1. Créer et lancer le conteneur MySQL

Le port `3307` sur la machine est relié au port `3306` du conteneur. Cette configuration permet d'éviter un conflit si le port `3306` est déjà utilisé.

```bash
docker run --name veillehub-db -e MYSQL_ROOT_PASSWORD=root -p 3307:3306 -d mysql:8.0
```

### 2. Vérifier que le conteneur fonctionne

```bash
docker ps
```

Le conteneur `veillehub-db` doit apparaître avec le statut `Up`.

### 3. Se connecter à MySQL dans le conteneur

```bash
docker exec -it veillehub-db mysql -u root -proot
```

### 4. Créer la base de données

Dans le terminal MySQL :

```sql
CREATE DATABASE veillehub
CHARACTER SET utf8mb4
COLLATE utf8mb4_unicode_ci;
```

Afficher les bases de données :

```sql
SHOW DATABASES;
```

Sélectionner la base :

```sql
USE veillehub;
```

---

## 📐 Modélisation de la base de données

La base de données contient quatre tables :

- `formateurs`
- `sujets`
- `apprenants`
- `presentations`

### Relations entre les tables

- Un formateur peut proposer plusieurs sujets : relation **1:N**.
- Un sujet est proposé par un seul formateur.
- Un apprenant peut présenter plusieurs sujets.
- Un sujet peut être présenté par plusieurs apprenants.
- La relation entre `apprenants` et `sujets` est **N:N**. Elle est représentée par la table intermédiaire `presentations`.

### Schéma relationnel

```text
FORMATEURS
-----------
id (PK)
nom
prenom
email (UNIQUE)
      |
      | 1
      |
      | N
SUJETS
-----------
id (PK)
titre
categorie
difficulte
description
date_creation
formateur_id (FK)
      |
      | 1
      |
      | N
PRESENTATIONS
-----------
id (PK)
apprenant_id (FK)
sujet_id (FK)
date_presentation
note
feedback
      |
      | N
      |
      | 1
APPRENANTS
-----------
id (PK)
nom
prenom
email (UNIQUE)
classe
```

### Règles de gestion et contraintes

| Table | Colonne | Règle |
|---|---|---|
| formateurs | id | PRIMARY KEY, AUTO_INCREMENT |
| formateurs | nom, prenom | NOT NULL |
| formateurs | email | NOT NULL, UNIQUE |
| sujets | titre | NOT NULL |
| sujets | categorie | Valeur parmi front, back, bdd, outils, soft_skills |
| sujets | difficulte | Valeur entre 1 et 3 |
| sujets | date_creation | DEFAULT CURRENT_DATE |
| sujets | formateur_id | FOREIGN KEY, NOT NULL |
| apprenants | nom, prenom | NOT NULL |
| apprenants | email | NOT NULL, UNIQUE |
| apprenants | classe | DEFAULT 'A1' |
| presentations | apprenant_id, sujet_id | FOREIGN KEY, NOT NULL |
| presentations | date_presentation | NOT NULL |
| presentations | note | NULL ou valeur entre 0 et 20 |
| presentations | feedback | Facultatif |
| presentations | apprenant_id + sujet_id | UNIQUE |

### Comportement des clés étrangères

- `presentations.apprenant_id` référence `apprenants.id` avec `ON DELETE CASCADE` : supprimer un apprenant supprime ses présentations.
- `presentations.sujet_id` référence `sujets.id` avec `ON DELETE RESTRICT` : un sujet déjà présenté ne peut pas être supprimé.
- `sujets.formateur_id` référence `formateurs.id` : un formateur utilisé par un sujet ne peut pas être supprimé sans traiter d'abord ses sujets.

La contrainte `UNIQUE (apprenant_id, sujet_id)` empêche un apprenant de présenter deux fois le même sujet.

---

## 🗃️ Structure des fichiers SQL

```text
database/
├── schema.sql
└── seed.sql
```

### `schema.sql`

Ce fichier crée les quatre tables et leurs contraintes :

1. `formateurs`
2. `sujets`
3. `apprenants`
4. `presentations`

Les tables doivent être créées dans un ordre qui respecte les clés étrangères : les tables référencées avant les tables qui les utilisent.

### `seed.sql`

Ce fichier remplit la base avec les données de test demandées :

| Données | Quantité minimale |
|---|---:|
| Formateurs | 3 |
| Sujets | 10 |
| Apprenants | 12 |
| Présentations | 15 |
| Présentations non notées | 3 |

Le jeu de données doit également contenir :

- Au moins 2 sujets jamais présentés.
- Au moins 1 apprenant sans présentation.
- Des catégories et des niveaux de difficulté variés.

---

## ⚙️ Exécution des fichiers SQL

Les commandes suivantes sont à lancer depuis le dossier du projet.

### Importer le schéma

```bash
docker exec -i veillehub-db mysql -u root -proot < database/schema.sql
```

### Importer les données de test

```bash
docker exec -i veillehub-db mysql -u root -proot veillehub < database/seed.sql
```

> **PowerShell :** l'opérateur `<` n'est pas pris en charge comme redirection d'entrée. Utilisez plutôt :

```powershell
Get-Content .\database\schema.sql -Raw | docker exec -i veillehub-db mysql -u root -proot
```

```powershell
Get-Content .\database\seed.sql -Raw | docker exec -i veillehub-db mysql -u root -proot veillehub
```

### Vérifier les tables et les données

Se connecter à MySQL :

```bash
docker exec -it veillehub-db mysql -u root -proot
```

Puis exécuter :

```sql
USE veillehub;
SHOW TABLES;

DESCRIBE formateurs;
DESCRIBE sujets;
DESCRIBE apprenants;
DESCRIBE presentations;

SELECT * FROM formateurs;
SELECT * FROM sujets;
SELECT * FROM apprenants;
SELECT * FROM presentations;
```

---

## Connexion PHP avec PDO

La connexion à MySQL est centralisée dans :

```text
config/database.php
```

Exemple de configuration :

```php
<?php

$host = '127.0.0.1';
$port = 3307;
$dbname = 'veillehub';
$username = 'root';
$password = 'root';

try {
    $pdo = new PDO(
        "mysql:host=$host;port=$port;dbname=$dbname;charset=utf8mb4",
        $username,
        $password,
        [
            PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
            PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC
        ]
    );
} catch (PDOException $e) {
    die("Erreur de connexion à la base de données : " . $e->getMessage());
}
```

**Explication :**

- `PDO` permet à PHP de communiquer avec MySQL.
- `host` indique l'adresse du serveur MySQL.
- `port` indique le port exposé par Docker (`3307`).
- `dbname` indique la base de données utilisée (`veillehub`).
- `charset=utf8mb4` permet de gérer correctement les caractères accentués.
- `PDO::ERRMODE_EXCEPTION` permet de détecter les erreurs SQL sous forme d'exceptions.
- `PDO::FETCH_ASSOC` retourne les résultats sous forme de tableaux associatifs.

> Le port `3307` est utilisé par PHP depuis la machine hôte. À l'intérieur du conteneur Docker, MySQL écoute sur le port `3306`.

---

## Fonctionnalités de l'application

### 1. Gestion des sujets

- Afficher la liste des sujets avec le nom du formateur.
- Ajouter un sujet avec validation des champs.
- Modifier un sujet.
- Supprimer un sujet.
- Refuser la suppression d'un sujet déjà présenté et afficher un message explicatif.

### 2. Gestion des apprenants

- Afficher la liste des apprenants.
- Ajouter un apprenant.
- Modifier ses informations.
- Supprimer un apprenant et ses présentations associées.
- Vérifier le format de l'email et son unicité.

### 3. Gestion des présentations

- Afficher les présentations de la plus récente à la plus ancienne.
- Afficher le nom de l'apprenant et le titre du sujet.
- Planifier une présentation avec un apprenant, un sujet et une date.
- Empêcher un apprenant de présenter deux fois le même sujet.
- Ajouter une note sur 20 et un feedback.
- Supprimer une présentation.

### 4. Statistiques (`index.php`)

La page d'accueil affiche :

- Le nombre total d'apprenants.
- Le nombre total de sujets.
- Le nombre total de présentations.
- La note moyenne générale.
- La note moyenne par sujet.
- Le Top 3 des apprenants.
- Le nombre de présentations par catégorie.
- Les sujets jamais présentés.
- Les apprenants sans présentation.

Les statistiques sont calculées à partir des données réelles de la base de données.

---

##  Structure du projet

Exemple d'organisation des fichiers :

```text
VeilleHub/
│
└── database.php
│
├── schema.sql
└── seed.sql
│
├── apprenants/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── sujets/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
├── presentations/
│   ├── index.php
│   ├── create.php
│   ├── edit.php
│   └── delete.php
│
│
├── index.php
└── README.md
```

> Cette arborescence est un exemple : adaptez les noms et les chemins à l'organisation réelle de votre projet.

---

## Lancer le projet

### 1. Démarrer le conteneur MySQL

```bash
docker start veillehub-db
```

### 2. Démarrer le serveur PHP

Depuis le dossier qui contient `index.php` :

```bash
php -S localhost:8000
```

### 3. Ouvrir l'application

Dans le navigateur :

```text
http://localhost:8000
```

---

## Fonctionnement général

```text
Utilisateur
    |
    v
Navigateur Web
    |
    v
Frontend HTML / CSS / JavaScript
    |
    v
Fichiers PHP
    |
    v
PDO
    |
    v
MySQL (Docker)
    |
    v
Base de données veillehub
```

1. L'utilisateur effectue une action depuis le navigateur.
2. Le navigateur envoie une requête vers un fichier PHP.
3. PHP traite les données et communique avec MySQL grâce à PDO.
4. MySQL exécute la requête SQL.
5. PHP récupère le résultat et renvoie une réponse au navigateur.

---

## 🔐 Bonnes pratiques

- Utiliser les requêtes préparées PDO pour les données venant des formulaires.
- Valider les champs côté PHP avant l'insertion ou la modification.
- Vérifier les emails avec `filter_var()`.
- Gérer les erreurs avec `try/catch`.
- Utiliser `htmlspecialchars()` lors de l'affichage des données.
- Ne jamais supprimer une présentation ou un sujet sans vérifier les règles de gestion.
- Ne pas enregistrer de mots de passe ou d'informations sensibles dans le dépôt GitHub.

---
