# Projet PHP MVC — Touche pas au klaxon

## Description

Ce projet est une application web développée en **PHP avec une architecture MVC (Model View Controller)**.
Il permet de gérer des trajets entre différentes agences.

Les utilisateurs peuvent consulter les trajets disponibles, se connecter et créer leurs propres trajets.

Un administrateur dispose également d’un accès à un panneau d’administration.

---

# Technologies utilisées

* PHP 8
* MySQL
* Bootstrap 5
* Architecture MVC
* XAMPP (Apache + MySQL)

---

# Structure du projet

```
klaxon
│
├── app
│   ├── config
│   │   └── database.php
│   │
│   ├── controllers
│   │   ├── AdminController.php
│   │   ├── AuthController.php
│   │   └── TripController.php
│   │
│   ├── models
│   │   ├── Agency.php
│   │   ├── Trip.php
│   │   └── User.php
│   │
│   └── public
│       └── index.php
│
├── views
│   ├── header.php
│   ├── footer.php
│   ├── home.php
│   ├── login.php
│   ├── trip_create.php
│   ├── trip_edit.php
│   └── admin.php
│
├── database
│   ├── schema.sql
│   └── seed.sql
│
└── README.md
```

---

# Installation

## 1. Cloner ou télécharger le projet

Placer le dossier dans :

```
xampp/htdocs/
```

Exemple :

```
C:\xampp\htdocs\klaxon
```

---

## 2. Démarrer XAMPP

Lancer :

* Apache
* MySQL

---

## 3. Importer la base de données

Ouvrir :

```
http://localhost/phpmyadmin
```

Créer une base :

```
klaxon
```

Importer ensuite les fichiers :

```
database/schema.sql
database/seed.sql
```

---

## 4. Lancer le projet

Ouvrir dans le navigateur :

```
http://localhost/klaxon/app/public
```

---

# Comptes de test

## Utilisateur

Email :

```
user@test.com
```

Mot de passe :

```
123456
```

---

## Administrateur

Email :

```
admin@test.com
```

Mot de passe :

```
123456
```

---

# Fonctionnalités

### Utilisateur

* Voir les trajets disponibles
* Se connecter
* Créer un trajet
* Modifier un trajet
* Supprimer un trajet

---

### Administrateur

* Accès au panneau d'administration
* Gestion générale de l'application

---

# Architecture MVC

Le projet suit le modèle **MVC** :

### Model

Gestion de la base de données

```
User.php
Trip.php
Agency.php
```

### View

Affichage HTML

```
home.php
login.php
trip_create.php
trip_edit.php
admin.php
```

### Controller

Gestion de la logique applicative

```
AuthController.php
TripController.php
AdminController.php
```

---

# Auteur

Projet réalisé dans le cadre d'un devoir PHP MVC.
